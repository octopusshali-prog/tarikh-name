@extends('app.layouts.master')
@section('content')
@include('app.sections.slider')
@include('app.sections.intro')
@include('app.sections.notes-slider', ['notes' => $notes])
@include('app.sections.article')
@include('app.sections.about-section')
@endsection