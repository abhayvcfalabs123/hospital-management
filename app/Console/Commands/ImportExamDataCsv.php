<?php

namespace App\Console\Commands;

use App\Models\ExamCategory;
use App\Models\ExamTypes;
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



        $this->info('✅ Exams imported successfully.');
    }
}
