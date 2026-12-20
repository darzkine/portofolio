@extends('layouts.main')

@section('title', $seo['title'])
@section('description', $seo['description'])

@section('content')
    @include('sections.hero')
    @include('sections.tech-strip')
    @include('sections.projects')
    @include('sections.skills')
    @include('sections.experience')
    @include('sections.process')
    @include('sections.services')
@endsection
