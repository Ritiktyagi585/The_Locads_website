<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
class PageController extends Controller
{
    public function home()
    {
        return view('pages.home.index');
    }

    public function about()
    {
        return view('pages.about.index');
    }

    public function services()
    {
        return view('pages.services.index');
    }

    public function industries()
    {
        return view('pages.industries.index');
    }

    public function signage()
    {
        return view('pages.partership.index');
    }

    public function contact()
    {
        return view('pages.contact.index');
    }

    public function bookDemo()
    {
        return view('pages.contact.book-demo');
    }

    public function faq()
    {
        return view('pages.faq.index');
    }

    public function privacyPolicy()
    {
        return view('pages.privacy-policy.index');
    }

    public function termsOfService()
    {
        return view('pages.terms-of-service.index');
    }
}
