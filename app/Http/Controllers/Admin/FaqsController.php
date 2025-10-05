<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\FaqsResource;
use App\Models\Faqs;
use Illuminate\Http\Request;

class FaqsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faqs = FaqsResource::collection(Faqs::orderBy('id', 'DESC')->get()) ;

        return $this->checkData($faqs) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $request->validate([
        //     'question_uz' => 'required',
        //     'question_ru' => 'required',
        //     'question_en' => 'required',
        //     'answer_uz' => 'required',
        //     'answer_ru' => 'required',
        //     'answer_en' => 'required',
        // ]);

        $data = Faqs::create($request->all());

        return $this->checkData($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(Faqs $faq)
    {
        return $this->checkData($faq) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Faqs $faq)
    {

        // return $request ;
        // $request->validate([
        //     'question_uz' => 'required',
        //     'question_ru' => 'required',
        //     'question_en' => 'required',
        //     'answer_uz' => 'required',
        //     'answer_ru' => 'required',
        //     'answer_en' => 'required',
        // ]);

        $data = $faq->update($request->all());

        return $this->checkData($data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faqs $faq)
    {
        $data = $faq->delete() ;

        return $this->checkData($data) ;
    }

}
