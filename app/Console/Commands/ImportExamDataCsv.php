<?php

namespace App\Console\Commands;

use App\Models\ExamCategory;
use App\Models\ExamTypes;
use App\Models\Material;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportExamDataCsv extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:exams-data-csv';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will use to import the csv data from uploaded file in public';

    public function handle()
    {

        set_time_limit(0);
        $path = public_path('cml_exam_category.csv');

        if (!file_exists($path)) {
            $this->error("CSV not found at: $path");
            return;
        }

        $rows = array_map('str_getcsv', file($path));
        $headers = array_map('trim', array_shift($rows));

        DB::transaction(function () use ($rows, $headers) {
            foreach ($rows as $index => $row) {
                if (count($row) !== count($headers)) {
                    $this->warn("⚠️ Skipped row $index due to mismatch column count.");
                    continue;
                }
                $record = array_combine($headers, $row);


                if (!$record || !isset($record['DESCRIZIONE']) || !$record['DESCRIZIONE']) continue;

                // Detect category
                $description = Str::lower($record['DESCRIZIONE METODICA (V)']);
                $categoryCode = $record['CODICE METODICA (V)'] ?? 1111; // 1111 static for other
                if ($description && $categoryCode) {
                    $category = ExamCategory::firstOrCreate(['title' => $description, 'code' => $categoryCode]);
                } else {
                    $category = ExamCategory::firstOrCreate(['title' => 'altro', 'code' => $categoryCode]);
                }

                $sampleType = match (true) {
                    Str::contains(Str::lower($record['DESCRIZIONE']), ['urine', 'urina']) => 'urine',
                    Str::contains(Str::lower($record['DESCRIZIONE']), ['blood', 'sangue']) => 'blood',
                    default => null,
                };

                ExamTypes::updateOrCreate(
                    [
                        'code' => $record['ID_ANALISI'],
                        'name'            => $record['DESCRIZIONE']
                    ],
                    [
                        'exam_category_id' => $category->id,
                        'name'            => $record['DESCRIZIONE'],
                        'code'             => $record['ID_ANALISI'],
                        'sample_type'      => $sampleType,
                        'price'            => 0,
                        'min_value'        => is_numeric($record['VAL. RIFERIMENTO MINIMO (V)']) ? (float) $record['VAL. RIFERIMENTO MINIMO (V)'] : null,
                        'max_value'        => is_numeric($record['VAL. DI RIFERIMENTO MASSIMO (V)']) ? (float) $record['VAL. DI RIFERIMENTO MASSIMO (V)'] : null,
                        'is_reportable'    => in_array(strtoupper(trim($record['REFERTABILE'] ?? '')), ['S', 'X']),
                        'processing_days'  => is_numeric($record['GIORNI LAVORAZIONE']) ? (int) $record['GIORNI LAVORAZIONE'] : null,
                    ]
                );
            }
        });

        // For material and anatomical site details
        $examDetailPath = public_path('exam_material_anatomical_details.csv');

        if (!file_exists($examDetailPath)) {
            $this->error("CSV not found at: $examDetailPath");
            return;
        }

        $examDetailRows = array_map('str_getcsv', file($examDetailPath));
        $examDetailHeaders = array_map('trim', array_shift($examDetailRows));

        DB::transaction(function () use ($examDetailRows, $examDetailHeaders) {
            foreach ($examDetailRows as $index => $row) {
                if (count($row) !== count($examDetailHeaders)) {
                    $this->warn("⚠️ Skipped row $index due to mismatch column count.");
                    continue;
                }
        
                $record = array_combine($examDetailHeaders, $row);
        
                if (!$record || !isset($record['ID_ANALISI']) || !$record['DESCRIZIONE ANALISI']) {
                    continue;
                }
        
                // 1. Find the exam type
                $examType = ExamTypes::where('code', $record['ID_ANALISI'])->first();
                if (!$examType) {
                    $this->warn("⚠️ ExamType not found for ID_ANALISI: {$record['ID_ANALISI']}");
                    continue;
                }
        
                // 2. Find or create the material
                if (!empty($record['ID_MATERIALE']) ) {
                    $material = Material::updateOrCreate(
                        ['code' => $record['ID_MATERIALE']],
                        ['name' => $record['DESCRIZIONE MATERIALE']]
                    );
                    
                    $examType->materials()->syncWithoutDetaching([$material->id]);
                } else {
                    $this->warn("⚠️ Material data missing for ID_MATERIALE: {$record['ID_ANALISI']}");
                    continue;
                }
                // $material = Material::updateOrCreate(
                //     ['material_id' => $record['ID_MATERIALE']],
                //     ['material_title' => $record['DESCRIZIONE MATERIALE']]
                // );
        
                // 3. Attach exam ↔ material (pivot table)
              
        
                $examType->update([
                    'anatomical_site_title' => $record['DESCRIZIONE SEDE ANATOMICA'],
                    'anatomical_site_id'    => $record['ID_SEDE_ANATOMICA'],
                ]);
            }
        });
        



        $this->info('✅ Exams imported successfully.');
    }
}
