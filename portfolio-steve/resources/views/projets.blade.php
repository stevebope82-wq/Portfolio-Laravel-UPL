@extends('app')

@section('title', 'Mes Projets')

@section('content')
    <section class="projets-page">
        <div class="section-title-centered">
            <span class="badge">PORTFOLIO</span>
            <h2>Mes Réalisations <span>Logicielles</span></h2>
            <p>Explorez les solutions que j'ai développées.</p>
        </div>

        <div class="projects-grid-full">
            @foreach($projects as $project)
                <div class="project-item {{ $project->is_special ? 'special' : '' }}">
                    <div class="project-icon">
                        <i class="fas {{ $project->icon }}"></i>
                    </div>
                    <div class="project-info">
                        <h3>{{ $project->title }}</h3>
                        <span class="tag">{{ $project->technologies }}</span>
                        <p>{{ $project->description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection