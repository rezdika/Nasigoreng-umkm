<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * AboutController
 * 
 * Handles about page functionality including:
 * - Company history and story
 * - Vision and mission
 * - Team information
 * - Company values
 */
class AboutController extends Controller
{
    /**
     * Display the about page
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {

        return view('about');
    }
}