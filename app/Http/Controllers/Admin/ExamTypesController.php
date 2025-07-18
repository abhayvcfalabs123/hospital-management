<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamTypes;
use Illuminate\Http\Request;

class ExamTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }
    // public function getTypesByCategory(Request $request)
    // {
    //     $categoryIds = (array) $request->input('category_ids', []);
      
    //     $examTypes = ExamTypes::with('examCategory')
    //         ->whereIn('exam_category_id', $categoryIds)
    //         ->get()
    //         ->map(function ($exam) {
    //             return [
    //                 'id' => $exam->id,
    //                 'name' => $exam->name,
    //                 'price' => $exam->price,
    //                 'duration_hours' => $exam->duration_hours,
    //                 'instructions' => $exam->instructions,
    //                 'category_id' => $exam->exam_category_id,
    //                 'category_title' => $exam->examCategory->title,
    //             ];
    //         });

         
    
    //     return response()->json([
    //         'success' => true,
    //         'data' => $examTypes,
    //         'message' => "Exam types fetched successfully"
    //     ]);
    // }
    public function getTypesByCategory(Request $request)
    {
        $categoryIds = (array) $request->input('category_ids', []);
      
        $examTypes = ExamTypes::with('examCategory')
            ->whereIn('exam_category_id', $categoryIds)
            ->get()
            ->map(function ($exam) {
                return [
                    'id' => $exam->id,
                    'name' => $exam->name,
                    'price' => $exam->price,
                    'duration_hours' => $exam->duration_hours,
                    'instructions' => $exam->instructions,
                    'category_id' => $exam->exam_category_id,
                    'category_title' => $exam->examCategory->title,
                ];
            });

    
        return response()->json([
            'success' => true,
            'data' => $examTypes,
            'message' => "Exam types fetched successfully"
        ]);
    }
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
