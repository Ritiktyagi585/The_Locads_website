<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function home()
    {
        return view('user.home.index');
    }

    public function about()
    {
        return view('user.about.index');
    }

    public function services()
    {
        return view('user.services.index');
    }

    /**
     * Industries Hub Page
     */
    public function industries()
    {
        return view('user.industries.index');
    }

    /**
     * Retail & Shopping Malls
     */
    public function retailAndMalls()
    {
        return view('user.industries.retail');
    }

    /**
     * Healthcare & Hospitals
     */
    public function healthcare()
    {
        return view('user.industries.healthcare');
    }

    /**
     * Corporate Offices & Enterprise
     */
    public function corporate()
    {
        return view('user.industries.corporate');
    }

    /**
     * Franchise / Partnership
     */
    public function signage()
    {
        return view('user.partership.index');
    }

    public function reseller()
    {
        return view('user.partership.reseller');
    }

    /**
     * Contact Page
     */
    public function contact()
    {
        return view('user.contact.index');
    }

    /**
     * Book Demo Page
     */
    public function bookDemo()
    {
        return view('user.contact.book-demo');
    }

    /**
     * FAQ Page
     */
    public function faq()
    {
        return view('user.faq.index');
    }

    /**
     * Privacy Policy
     */
    public function privacyPolicy()
    {
        return view('user.privacy-policy.index');
    }

    /**
     * Terms of Service
     */
    public function termsOfService()
    {
        return view('user.terms-of-service.index');
    }
}
