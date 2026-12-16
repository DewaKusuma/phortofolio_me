<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc></url>
    <url><loc>{{ route('about') }}</loc></url>
    <url><loc>{{ route('experience') }}</loc></url>
    <url><loc>{{ route('projects.index') }}</loc></url>
    <url><loc>{{ route('qa.index') }}</loc></url>
    <url><loc>{{ route('resume') }}</loc></url>
    <url><loc>{{ route('contact.index') }}</loc></url>
    @foreach($projects as $project)
    <url><loc>{{ route('projects.show', $project->slug) }}</loc></url>
    @endforeach
    @foreach($qaCases as $qa)
    <url><loc>{{ route('qa.show', $qa->slug) }}</loc></url>
    @endforeach
</urlset>
