<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Video;

class VideoController extends Controller
{
    public function showByCourse($idCourse)
{
    $videos = Video::where('idCourse', $idCourse)->get();

    return view('videos', compact('videos', 'idCourse'));
}

public function showByCategory($category)
{
    $videos = Video::where('category', $category)->get();

    return view('videos', compact('videos', 'category'));
}

}