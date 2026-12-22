<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\SEO;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Request;


class SEOController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        $data = [];
        $seo = SEO::get()->first();
        $data['seo'] = $seo;


        return view('admin.seo.edit', $data);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Request $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $seo = SEO::get()->first();

        $seo->title         = $seo->keywords      = trim(strip_tags((string) $request->input('title')));
        $seo->description   = trim(strip_tags((string) $request->input('description')));
        $seo->keywords      = trim(strip_tags((string) $request->input('keywords')));
        $seo->save();


        return redirect()->route('admin_seo_edit');
    }

}
