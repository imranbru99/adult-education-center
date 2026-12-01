@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nextledger offers Adult Learner Admissions, GED & Workforce Tracks, Evening Skills Labs, Financial Aid Desk, Student Services & Registrar, and Continuing Adult Education pathways across Milwaukee, Waukesha, West Allis, Greenfield & Greater Milwaukee.</p>
        <div class="grid-3">
            @foreach([
                ['adult-learner-admissions','Adult Learner Admissions','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['ged-workforce-tracks','GED & Workforce Tracks','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['evening-skills-labs','Evening Skills Labs','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80'],
                ['financial-aid-desk','Financial Aid Desk','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['student-services-registrar-adult','Student Services & Registrar','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-adult-education','Continuing Adult Education','https://images.unsplash.com/photo-1524178232170-62248dbd09d6?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
