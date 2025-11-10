<?php

namespace App\Http\Controllers;

use App\Form;
use App\Http\Requests\ContactFormRequest;



class FormController extends Controller
{
    public function index()
    {
        return view('forms/index');
    }

    public function confirm(ContactFormRequest $request)
    {

        // リダイレクト先はフォーム確認画面
        return view('forms/confirm', ['form' => $request]);
    }


        public function thanks(ContactFormRequest $request)
    {
        $form = new Form();
        $form->onamae = $request->onamae;
        $form->mail_address = $request->mail_address;
        $form->sex = $request->sex;
        $cates = implode(",", $request->cates);
        $form->cates = $request->cates;
        $form->area = $request->area;
        $form->message = $request->message;
        $form->image = $request->image;

        $form->save();

        return view('forms/thanks', ['form' => $request]);
    }


}
