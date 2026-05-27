@extends('layouts.app')

@section('title', $page->title)

@php
    $pageMetaDescription = $page->meta_description ?: $settings->get('meta_description');
@endphp

@section('meta_description', $pageMetaDescription)

@section('content')
    @foreach($page->visibleSections as $section)
        @php
            $blockView = 'blocks.' . str_replace('-', '_', $section->type);
        @endphp
        @if(view()->exists($blockView))
            @include($blockView, [
                'data' => $section->data ?? [],
                'page' => $page,
                'section' => $section,
            ])
        @endif
    @endforeach
@endsection
