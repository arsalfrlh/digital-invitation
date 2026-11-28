
@extends('layouts.app')

@section('title', 'Undangan Khitan Diandra Darmawansa')

@section('content')

    {{-- Opening Invitation --}}
    @include('partials.sections.hero')

    <main
        class="invitation-content"
        id="invitation-content">

        {{-- Profile --}}
        @include('partials.sections.profile')

        {{-- Event Information --}}
        @include('partials.sections.event')

        {{-- Location --}}
        @include('partials.sections.location')

        {{-- Photo Gallery --}}
        @include('partials.sections.gallery')

        {{-- Guestbook --}}
        @include('partials.sections.guestbook')

        {{-- Closing --}}
        @include('partials.sections.closing')

    </main>

@endsection
