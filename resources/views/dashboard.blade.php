@extends('layouts.app')

@section('title', 'CreatorBoost – YouTube SEO Dashboard')

@section('content')

{{-- ===================================================================
     TAB: OVERVIEW DASHBOARD
     =================================================================== --}}
<div data-panel="overview" class="tab-panel p-4 md:p-6 space-y-6 slide-in-up">

    <div class="grid gap-4 lg:grid-cols-[1.8fr_1fr]">
        <div class="cb-card pb-6 overflow-hidden relative">
            <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-r from-cb-red to-cb-accent opacity-10"></div>
            <div class="relative space-y-4">
                <div class="flex flex-wrap items-center gap-4 justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-3xl bg-cb-surface-2 flex items-center justify-center text-2xl font-bold text-cb-text">CB</div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-cb-muted">YouTube channel</p>
                            <h2 class="text-xl font-bold text-cb-text">CreatorBoost Studio</h2>
                            <p class="text-xs text-cb-muted">SEO dashboard inspired by YouTube creator studio layout.</p>
                        </div>
                    </div>
                    <button type="button" onclick="switchTab('upload-video')" class="btn-primary text-xs px-4 py-2">Upload Video</button>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-3xl bg-cb-surface-2 p-4">
                        <p class="text-[10px] text-cb-muted uppercase tracking-[0.2em] mb-2">Subscribers</p>
                        <p class="text-xl font-bold text-cb-text">4,821</p>
                        <p class="text-[10px] text-emerald-400">+8.2% this week</p>
                    </div>
                    <div class="rounded-3xl bg-cb-surface-2 p-4">
                        <p class="text-[10px] text-cb-muted uppercase tracking-[0.2em] mb-2">Views</p>
                        <p class="text-xl font-bold text-cb-text">128.4K</p>
                        <p class="text-blue-400">+12.5% this week</p>
                    </div>
                    <div class="rounded-3xl bg-cb-surface-2 p-4">
                        <p class="text-[10px] text-cb-muted uppercase tracking-[0.2em] mb-2">Watch time</p>
                        <p class="text-xl font-bold text-cb-text">3,290 hrs</p>
                        <p class="text-yellow-400">-2.1% from last week</p>
                    </div>
                    <div class="rounded-3xl bg-cb-surface-2 p-4">
                        <p class="text-[10px] text-cb-muted uppercase tracking-[0.2em] mb-2">SEO Score</p>
                        <p class="text-xl font-bold text-cb-text">72 / 100</p>
                        <p class="text-green-400">Improving</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="cb-card space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-cb-muted">Recommended actions</p>
                    <h3 class="text-lg font-bold text-cb-text">What to optimize next</h3>
                </div>
                <span class="badge badge-blue">YouTube Style</span>
            </div>
            <div class="space-y-3">
                @php
                $recommendations = [
                    ['label' => 'Add hashtags to description', 'status' => 'High priority'],
                    ['label' => 'Improve title structure with separators', 'status' => 'Medium'],
                    ['label' => 'Use longer descriptions with timestamps', 'status' => 'High priority'],
                ];
                @endphp
                @foreach($recommendations as $rec)
                <div class="flex items-start gap-3 p-4 rounded-3xl bg-cb-surface-2 border border-cb-border">
                    <div class="w-2.5 h-2.5 rounded-full bg-cb-red mt-2"></div>
                    <div class="flex-1">
                        <p class="text-sm text-cb-text font-semibold">{{ $rec['label'] }}</p>
                        <p class="text-[10px] text-cb-muted mt-1">{{ $rec['status'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid gap-4 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="cb-card overflow-hidden">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.2em] text-cb-muted">Sample simulation</p>
                    <h3 class="text-lg font-bold text-cb-text">SEO tags are generated first, then forwarded to the AI layer</h3>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="runSampleSimulation()" class="btn-primary text-xs px-3 py-2">Run Sample</button>
                    <span class="badge badge-purple">Demo Flow</span>
                </div>
            </div>

            <div class="mt-4 grid gap-3 lg:grid-cols-[1.05fr_0.95fr]">
                <div class="rounded-2xl border border-cb-border bg-cb-surface-2/70 p-4">
                    <p class="text-xs font-semibold text-cb-text">Generated tag package</p>
                    <div id="sample-tags" class="mt-3 flex flex-wrap gap-2">
                        @php $sampleTags = ['youtube seo', 'davao city vlog', 'beginner guide', 'content creator ph', 'viral title ideas', 'creator growth']; @endphp
                        @foreach($sampleTags as $tag)
                            <span class="rounded-full border border-cb-border bg-cb-surface px-2.5 py-1 text-[11px] text-cb-text">{{ $tag }}</span>
                        @endforeach
                    </div>
                    <div class="mt-4 rounded-xl border border-cb-accent/20 bg-cb-accent/10 p-3">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-cb-accent">Forwarded to OpenAI</p>
                        <p class="mt-1 text-sm text-cb-text">The mock payload combines topic, niche, and suggested tags before returning polished titles and descriptions.</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-cb-border bg-cb-surface-2/70 p-4">
                    <p class="text-xs font-semibold text-cb-text">SEO result snapshot</p>
                    <div class="mt-3 space-y-3">
                        <div class="flex items-center justify-between rounded-xl bg-cb-surface px-3 py-2">
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.2em] text-cb-muted">Suggested title</p>
                                <p class="text-sm font-semibold text-cb-text">Start YouTube in Davao in 2025</p>
                            </div>
                            <span id="sample-grade" class="badge badge-green">92</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-cb-surface px-3 py-2">
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.2em] text-cb-muted">SEO score</p>
                                <p id="sample-score" class="text-sm font-semibold text-cb-text">84/100</p>
                            </div>
                            <span class="badge badge-green">Ready</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-cb-surface px-3 py-2">
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.2em] text-cb-muted">AI handoff</p>
                                <p id="sample-forward" class="text-sm font-semibold text-cb-text">Davao City YouTube starter guide</p>
                            </div>
                            <span class="badge badge-purple">OpenAI</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-cb-surface px-3 py-2">
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.2em] text-cb-muted">Description strength</p>
                                <p class="text-sm font-semibold text-cb-text">Long-tail keywords included</p>
                            </div>
                            <span class="badge badge-blue">88</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-cb-surface px-3 py-2">
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.2em] text-cb-muted">Tag coverage</p>
                                <p class="text-sm font-semibold text-cb-text">Broad + niche combo</p>
                            </div>
                            <span class="badge badge-yellow">84</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="cb-card">
            <p class="text-[10px] uppercase tracking-[0.2em] text-cb-muted">Analytics preview</p>
            <h3 class="mt-1 text-lg font-bold text-cb-text">Performance pulse</h3>
            <div class="mt-4 space-y-3">
                <div class="rounded-2xl border border-cb-border bg-cb-surface-2/70 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-cb-text">CTR trend</span>
                        <span class="text-sm font-bold text-cb-red">+14%</span>
                    </div>
                    <div class="mt-2 h-2 rounded-full bg-cb-surface">
                        <div class="h-2 w-[72%] rounded-full bg-gradient-to-r from-cb-red to-cb-accent"></div>
                    </div>
                </div>
                <div class="rounded-2xl border border-cb-border bg-cb-surface-2/70 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-cb-text">Suggested focus</span>
                        <span class="text-sm font-bold text-cb-accent">Local search</span>
                    </div>
                    <p class="mt-2 text-xs text-cb-muted">Your strongest opportunity is still region-specific long-tail keywords.</p>
                </div>
                <div class="rounded-2xl border border-cb-border bg-cb-surface-2/70 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-cb-text">Next action</span>
                        <span class="text-sm font-bold text-cb-yellow">Refresh tags</span>
                    </div>
                    <p class="mt-2 text-xs text-cb-muted">A short tag refresh can lift the next video’s discovery potential quickly.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mt-4">
        @php
        $feedVideos = [
            ['title' => 'How to Start YouTube in Davao City 2025', 'channel' => 'CreatorBoost Studio', 'views' => '24K views', 'time' => '2 hours ago'],
            ['title' => 'Best Budget Cameras for Beginners Philippines', 'channel' => 'CreatorBoost Studio', 'views' => '18K views', 'time' => '1 day ago'],
            ['title' => 'Street Food Tour in Bankerohan Market', 'channel' => 'CreatorBoost Studio', 'views' => '31K views', 'time' => '3 days ago'],
        ];
        @endphp
        @foreach($feedVideos as $video)
        <div class="cb-card overflow-hidden rounded-3xl">
            <div class="h-40 bg-gradient-to-br from-cb-red to-cb-accent"></div>
            <div class="p-4">
                <p class="text-sm font-semibold text-cb-text mb-2">{{ $video['title'] }}</p>
                <div class="flex items-center justify-between text-[11px] text-cb-muted">
                    <span>{{ $video['channel'] }}</span>
                    <span>{{ $video['views'] }}</span>
                </div>
                <div class="mt-3 text-[10px] text-cb-muted">{{ $video['time'] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
        $stats = [
            ['label' => 'Total Views',       'value' => '128.4K', 'change' => '+12.5%', 'up' => true,  'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>', 'color' => 'from-blue-500 to-cyan-400'],
            ['label' => 'Subscribers',       'value' => '4,821',  'change' => '+8.2%',  'up' => true,  'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>', 'color' => 'from-purple-500 to-pink-500'],
            ['label' => 'Avg. SEO Score',    'value' => '72/100', 'change' => '+5 pts', 'up' => true,  'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>', 'color' => 'from-cb-red to-orange-400'],
            ['label' => 'Watch Time (hrs)',  'value' => '3,290',  'change' => '-2.1%',  'up' => false, 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>', 'color' => 'from-emerald-500 to-teal-400'],
        ];
        @endphp
        @foreach($stats as $stat)
        <div class="cb-card group cursor-default">
            <div class="flex items-start justify-between mb-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br {{ $stat['color'] }} flex items-center justify-center flex-shrink-0 shadow-lg">
                    <svg class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">{!! $stat['icon'] !!}</svg>
                </div>
                <span class="badge {{ $stat['up'] ? 'badge-green' : 'badge-red' }}">{{ $stat['change'] }}</span>
            </div>
            <div class="text-2xl font-bold text-cb-text">{{ $stat['value'] }}</div>
            <div class="text-xs text-cb-muted mt-0.5">{{ $stat['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Main grid: Chart + Top videos --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">

        {{-- Views Chart --}}
        <div class="xl:col-span-2 cb-card">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-sm font-bold text-cb-text">Video Performance</h2>
                    <p class="text-xs text-cb-muted">Last 7 videos · Views & SEO Score</p>
                </div>
                <div class="flex gap-2">
                    <span class="flex items-center gap-1.5 text-xs text-cb-muted"><span class="w-2.5 h-2.5 rounded-sm bg-cb-red"></span>Views</span>
                    <span class="flex items-center gap-1.5 text-xs text-cb-muted"><span class="w-2.5 h-2.5 rounded-sm bg-cb-accent"></span>SEO Score</span>
                </div>
            </div>
            {{-- Bar chart visual --}}
            <div class="flex items-end gap-2 h-36 mt-2" id="bar-chart">
                @php
                $chartData = [
                    ['label' => 'V1', 'views' => 85, 'seo' => 68],
                    ['label' => 'V2', 'views' => 55, 'seo' => 52],
                    ['label' => 'V3', 'views' => 70, 'seo' => 75],
                    ['label' => 'V4', 'views' => 90, 'seo' => 82],
                    ['label' => 'V5', 'views' => 45, 'seo' => 40],
                    ['label' => 'V6', 'views' => 78, 'seo' => 70],
                    ['label' => 'V7', 'views' => 95, 'seo' => 88],
                ];
                @endphp
                @foreach($chartData as $bar)
                <div class="chart-bar">
                    <div class="w-full flex items-end justify-center gap-1 flex-1">
                        <div class="chart-bar-fill bg-cb-red/80 hover:bg-cb-red transition-colors cursor-pointer rounded-t"
                             style="height: {{ $bar['views'] }}%" title="{{ $bar['views'] }}% views"></div>
                        <div class="chart-bar-fill bg-cb-accent/80 hover:bg-cb-accent transition-colors cursor-pointer rounded-t"
                             style="height: {{ $bar['seo'] }}%" title="{{ $bar['seo'] }} SEO"></div>
                    </div>
                    <span class="text-[10px] text-cb-muted mt-1">{{ $bar['label'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- SEO Score Donut + Channel Health --}}
        <div class="cb-card flex flex-col gap-4">
            <div>
                <h2 class="text-sm font-bold text-cb-text">Channel Health Score</h2>
                <p class="text-xs text-cb-muted">Based on last 10 videos</p>
            </div>
            {{-- Donut SVG --}}
            <div class="flex flex-col items-center">
                <div class="relative w-32 h-32">
                    <svg class="w-32 h-32 -rotate-90" viewBox="0 0 120 120">
                        <circle cx="60" cy="60" r="54" fill="none" stroke="#1C1F2B" stroke-width="12"/>
                        <circle cx="60" cy="60" r="54" fill="none" stroke="url(#scoreGrad)" stroke-width="12"
                                stroke-dasharray="339" stroke-dashoffset="92" stroke-linecap="round"
                                class="score-ring-progress" style="--target-offset: 92"/>
                        <defs>
                            <linearGradient id="scoreGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#FF3B3B"/>
                                <stop offset="100%" stop-color="#FFB800"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-extrabold text-cb-text">73</span>
                        <span class="text-[10px] text-cb-muted font-medium">/ 100</span>
                    </div>
                </div>
                <span class="mt-2 badge badge-yellow">Good</span>
            </div>
            {{-- Breakdown bars --}}
            <div class="space-y-2.5 mt-auto">
                @php
                $health = [
                    ['label' => 'Title Opt.',    'pct' => 82, 'color' => 'bg-cb-red'],
                    ['label' => 'Description',   'pct' => 68, 'color' => 'bg-cb-accent'],
                    ['label' => 'Tags',          'pct' => 74, 'color' => 'bg-cb-purple'],
                    ['label' => 'Thumbnail',     'pct' => 55, 'color' => 'bg-cb-yellow'],
                ];
                @endphp
                @foreach($health as $h)
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-cb-muted">{{ $h['label'] }}</span>
                        <span class="text-cb-text font-semibold">{{ $h['pct'] }}%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill {{ $h['color'] }}" style="width: {{ $h['pct'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent Videos Table --}}
    <div class="cb-card">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-sm font-bold text-cb-text">Recent Videos</h2>
                <p class="text-xs text-cb-muted">Tap a video to analyze with SEO Scorer</p>
            </div>
            <button onclick="switchTab('seo-scorer')" class="btn-primary text-xs py-2 px-3">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Analyze Video
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[580px]">
                <thead>
                    <tr class="border-b border-cb-border">
                        <th class="text-left text-xs text-cb-muted font-semibold pb-3 pr-4">Video</th>
                        <th class="text-right text-xs text-cb-muted font-semibold pb-3 px-3">Views</th>
                        <th class="text-right text-xs text-cb-muted font-semibold pb-3 px-3">SEO Score</th>
                        <th class="text-right text-xs text-cb-muted font-semibold pb-3 px-3">Status</th>
                        <th class="text-right text-xs text-cb-muted font-semibold pb-3 pl-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cb-border">
                    @php
                    $videos = [
                        ['title' => 'How to Start YouTube in Davao City 2025',       'views' => '24.1K', 'score' => 88, 'status' => 'Excellent'],
                        ['title' => 'Best Budget Cameras for Beginners Philippines', 'views' => '18.7K', 'score' => 72, 'status' => 'Good'],
                        ['title' => 'Vlog: Street Food Tour in Bankerohan Market',   'views' => '31.4K', 'score' => 55, 'status' => 'Fair'],
                        ['title' => 'My Camera Setup 2025 | Budget Creator Tips',    'views' => '9.2K',  'score' => 40, 'status' => 'Poor'],
                        ['title' => 'How I Got 1000 Subscribers in 30 Days',         'views' => '44.9K', 'score' => 91, 'status' => 'Excellent'],
                    ];
                    $statusClass = ['Excellent' => 'badge-green', 'Good' => 'badge-blue', 'Fair' => 'badge-yellow', 'Poor' => 'badge-red'];
                    $scoreClass  = ['Excellent' => 'score-excellent', 'Good' => 'score-good', 'Fair' => 'score-fair', 'Poor' => 'score-poor'];
                    @endphp
                    @foreach($videos as $v)
                    <tr class="group hover:bg-cb-surface-2 transition-colors cursor-pointer" onclick="loadVideoToScorer('{{ addslashes($v['title']) }}', {{ $v['score'] }})">
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-7 rounded bg-gradient-to-br from-cb-red/30 to-cb-red/10 border border-cb-border flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-cb-red" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                                <span class="text-cb-text text-xs font-medium line-clamp-1 group-hover:text-cb-red transition-colors">{{ $v['title'] }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-3 text-right text-xs text-cb-muted font-medium">{{ $v['views'] }}</td>
                        <td class="py-3 px-3 text-right">
                            <span class="text-sm font-bold {{ $scoreClass[$v['status']] }}">{{ $v['score'] }}</span>
                        </td>
                        <td class="py-3 px-3 text-right">
                            <span class="badge {{ $statusClass[$v['status']] }}">{{ $v['status'] }}</span>
                        </td>
                        <td class="py-3 pl-3 text-right">
                            <button class="text-cb-muted hover:text-cb-accent text-xs font-semibold transition-colors">Analyze →</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tips Row --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @php
        $tips = [
            ['icon' => '🎯', 'title' => 'Keyword in First 3 Words', 'desc' => '4 of your last 5 videos are missing target keywords in the title opening.', 'badge' => 'High Priority', 'badge_class' => 'badge-red'],
            ['icon' => '📝', 'title' => 'Description Length',        'desc' => 'Aim for 250–400 words. Your average is 87 words. Longer descriptions rank better.', 'badge' => 'Medium',        'badge_class' => 'badge-yellow'],
            ['icon' => '🏷️', 'title' => 'Use All 500 Tag Characters','desc' => 'You\'re using only 34% of your tag space. Add more niche and long-tail keywords.', 'badge' => 'Medium',       'badge_class' => 'badge-yellow'],
        ];
        @endphp
        @foreach($tips as $tip)
        <div class="cb-card hover:border-cb-accent/40 transition-all">
            <div class="flex items-start gap-3 mb-3">
                <span class="text-2xl">{{ $tip['icon'] }}</span>
                <div class="flex-1">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-sm font-bold text-cb-text leading-tight">{{ $tip['title'] }}</p>
                        <span class="badge {{ $tip['badge_class'] }} flex-shrink-0">{{ $tip['badge'] }}</span>
                    </div>
                </div>
            </div>
            <p class="text-xs text-cb-muted leading-relaxed">{{ $tip['desc'] }}</p>
        </div>
        @endforeach
    </div>
</div>


{{-- ===================================================================
     TAB: UPLOAD VIDEO
     =================================================================== --}}
<div data-panel="upload-video" class="tab-panel hidden p-4 md:p-6 slide-in-up">
    <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="cb-card space-y-5">
            <div>
                <p class="text-[10px] uppercase tracking-[0.2em] text-cb-muted">Upload workflow</p>
                <h2 class="text-lg font-bold text-cb-text">Upload a video to prep it for SEO analysis</h2>
                <p class="mt-2 text-sm text-cb-muted">This demo keeps everything in the current session so you can test the experience right away without introducing database changes.</p>
            </div>

            <form onsubmit="handleUploadVideo(event)" class="space-y-4">
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="cb-label" for="upload-title">Video Title</label>
                        <input type="text" id="upload-title" class="cb-input" placeholder="e.g. How to Start YouTube in Davao City 2025" required />
                    </div>
                    <div>
                        <label class="cb-label" for="upload-category">Category</label>
                        <input type="text" id="upload-category" class="cb-input" placeholder="Education, Vlog, Tech..." />
                    </div>
                </div>

                <div>
                    <label class="cb-label" for="upload-description">Description</label>
                    <textarea id="upload-description" class="cb-input cb-textarea" rows="4" placeholder="Write a short summary for your new upload..." required></textarea>
                </div>

                <div>
                    <label class="cb-label" for="upload-tags">Tags</label>
                    <input type="text" id="upload-tags" class="cb-input" placeholder="youtube seo, davao city, beginner guide" />
                </div>

                <div>
                    <label class="cb-label" for="upload-file">Video File</label>
                    <label class="flex cursor-pointer items-center justify-between gap-3 rounded-2xl border border-dashed border-cb-border bg-cb-surface-2/70 px-4 py-3 text-sm text-cb-text transition hover:border-cb-accent/60">
                        <span id="upload-file-label">Choose a video file</span>
                        <span class="rounded-full bg-cb-accent/15 px-3 py-1 text-[11px] font-semibold text-cb-accent">Browse</span>
                        <input type="file" id="upload-file" accept="video/*" class="hidden" onchange="updateUploadLabel()" />
                    </label>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="btn-primary text-xs px-4 py-2">Publish to Studio</button>
                    <button type="button" onclick="clearUploadForm()" class="px-4 py-2 rounded-xl border border-cb-border text-cb-text text-xs font-semibold hover:bg-cb-surface-2 transition-colors">Reset</button>
                </div>
            </form>
        </div>

        <div class="cb-card space-y-4">
            <div>
                <p class="text-[10px] uppercase tracking-[0.2em] text-cb-muted">What happens next</p>
                <h3 class="text-lg font-bold text-cb-text">Your upload is instantly ready for optimization</h3>
            </div>
            <ul class="space-y-2 text-sm text-cb-muted">
                <li class="flex gap-2"><span class="text-cb-accent">•</span> The title, description, and tags are copied into the SEO scorer.</li>
                <li class="flex gap-2"><span class="text-cb-accent">•</span> Your chosen file name is kept as the upload preview.</li>
                <li class="flex gap-2"><span class="text-cb-accent">•</span> You can continue with AI suggestions and metadata refinement right away.</li>
            </ul>
            <div class="rounded-2xl border border-cb-border bg-cb-surface-2/70 p-4">
                <p class="text-[10px] uppercase tracking-[0.2em] text-cb-muted">Upload preview</p>
                <p id="upload-preview" class="mt-2 text-sm font-semibold text-cb-text">No video uploaded yet.</p>
            </div>
        </div>
    </div>
</div>

{{-- ===================================================================
     TAB: SEO SCORING ENGINE
     =================================================================== --}}
<div data-panel="seo-scorer" class="tab-panel hidden p-4 md:p-6 slide-in-up">
    <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

        {{-- Input Form --}}
        <div class="xl:col-span-3 space-y-5">

            {{-- Video URL input --}}
            <div class="cb-card">
                <h2 class="text-sm font-bold text-cb-text mb-1">Analyze a YouTube Video</h2>
                <p class="text-xs text-cb-muted mb-4">Enter your video metadata or paste a URL to auto-fill (mock).</p>
                <div class="flex gap-2">
                    <input type="url" id="yt-url" placeholder="https://www.youtube.com/watch?v=..." class="cb-input flex-1 text-xs" />
                    <button onclick="mockFetchVideo()" class="btn-primary text-xs whitespace-nowrap px-4">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Fetch
                    </button>
                </div>
            </div>

            {{-- Metadata Fields --}}
            <div class="cb-card space-y-4">
                <h2 class="text-sm font-bold text-cb-text">Video Metadata</h2>

                {{-- Title --}}
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="cb-label" for="meta-title">Video Title <span class="text-cb-red normal-case font-normal">· 40% weight</span></label>
                        <div class="flex items-center gap-2">
                            <span id="title-char-count" class="text-[10px] text-cb-muted">0/100</span>
                            <span id="title-score-badge" class="badge badge-red text-[9px]">0/40</span>
                        </div>
                    </div>
                    <input type="text" id="meta-title" class="cb-input" placeholder="e.g. How to Start YouTube in Davao City 2025 (Beginner Guide)"
                           oninput="calcSeo()" maxlength="100" />
                    <div id="title-hints" class="mt-2 space-y-1"></div>
                </div>

                {{-- Description --}}
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="cb-label" for="meta-desc">Description <span class="text-cb-red normal-case font-normal">· 30% weight</span></label>
                        <div class="flex items-center gap-2">
                            <span id="desc-word-count" class="text-[10px] text-cb-muted">0 words</span>
                            <span id="desc-score-badge" class="badge badge-red text-[9px]">0/30</span>
                        </div>
                    </div>
                    <textarea id="meta-desc" class="cb-input cb-textarea" placeholder="Write a detailed description (aim for 250–400 words). Include primary keyword in the first line..."
                              oninput="calcSeo()" rows="5"></textarea>
                    <div id="desc-hints" class="mt-2 space-y-1"></div>
                </div>

                {{-- Tags --}}
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="cb-label" for="meta-tags">Tags <span class="text-cb-red normal-case font-normal">· 20% weight</span></label>
                        <div class="flex items-center gap-2">
                            <span id="tag-char-count" class="text-[10px] text-cb-muted">0/500</span>
                            <span id="tags-score-badge" class="badge badge-red text-[9px]">0/20</span>
                        </div>
                    </div>
                    <input type="text" id="meta-tags" class="cb-input" placeholder="youtube tutorial, davao city vlog, beginner guide, seo tips..."
                           oninput="calcSeo()" maxlength="500" />
                    <p class="text-[10px] text-cb-muted mt-1">Separate tags with commas. Aim for 10–15 tags and use all 500 characters.</p>
                    <div id="tags-hints" class="mt-2 space-y-1"></div>
                </div>

                {{-- Category --}}
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="cb-label" for="meta-category">Category <span class="text-cb-red normal-case font-normal">· optional</span></label>
                        <span class="text-[10px] text-cb-muted">Used for upload preview</span>
                    </div>
                    <input type="text" id="meta-category" class="cb-input" placeholder="Education, Vlog, Tech, Business..." maxlength="60" />
                </div>

                {{-- Thumbnail text --}}
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="cb-label" for="meta-thumb">Thumbnail Text / Alt Description <span class="text-cb-red normal-case font-normal">· 10% weight</span></label>
                        <span id="thumb-score-badge" class="badge badge-red text-[9px]">0/10</span>
                    </div>
                    <input type="text" id="meta-thumb" class="cb-input" placeholder="e.g. 5 TIPS, BEGINNER GUIDE 2025, SHOCKING RESULTS..."
                           oninput="calcSeo()" maxlength="60" />
                    <div id="thumb-hints" class="mt-2 space-y-1"></div>
                </div>

                {{-- Keyword relevance --}}
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="cb-label">Keyword Relevance <span class="text-cb-red normal-case font-normal">· 10% weight</span></label>
                        <span id="keyword-score-badge" class="badge badge-red text-[9px]">0/10</span>
                    </div>
                    <div id="keyword-hints" class="mt-2 space-y-1"></div>
                </div>

                <div class="flex flex-wrap gap-3 pt-2 border-t border-cb-border">
                    <button onclick="calcSeo()" class="btn-primary text-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Recalculate Score
                    </button>
                    <button onclick="clearSeoForm()" class="btn-secondary text-xs">Clear Fields</button>
                    <button onclick="transferSeoToUpload()" class="btn-accent text-xs">
                        ↪ Transfer to Upload
                    </button>
                    <button onclick="switchTab('ai-recommend'); prefillAI()" class="btn-accent text-xs">
                        ✨ Get AI Suggestions
                    </button>
                </div>
            </div>
        </div>

        {{-- Score Panel --}}
        <div class="xl:col-span-2 space-y-4">

            {{-- Score Ring --}}
            <div class="cb-card flex flex-col items-center text-center gap-4">
                <div>
                    <h2 class="text-sm font-bold text-cb-text">SEO Score</h2>
                    <p class="text-xs text-cb-muted">Real-time analysis</p>
                </div>
                <div class="relative w-56 h-56">
                    <svg class="w-56 h-56 -rotate-90" viewBox="0 0 160 160">
                        <circle cx="80" cy="80" r="70" fill="none" stroke="#1C1F2B" stroke-width="14"/>
                        <circle id="seo-ring" cx="80" cy="80" r="70" fill="none" stroke="url(#seoGrad)" stroke-width="14"
                                stroke-dasharray="439.8" stroke-dashoffset="439.8" stroke-linecap="round"
                                style="transition: stroke-dashoffset 0.8s cubic-bezier(0.34,1.56,0.64,1)"/>
                        <defs>
                            <linearGradient id="seoGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#FF3B3B"/>
                                <stop offset="50%" stop-color="#FFB800"/>
                                <stop offset="100%" stop-color="#22C55E"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span id="seo-total-score" class="text-6xl font-extrabold text-cb-text transition-all">0</span>
                        <span class="text-sm text-cb-muted">/100</span>
                        <span id="seo-grade-label" class="mt-2 badge badge-red text-[11px]">No Data</span>
                    </div>
                </div>

                {{-- Sub-scores --}}
                <div class="w-full space-y-3">
                    @php
                    $subScores = [
                        ['id' => 'bar-title', 'label' => 'TS = Title Optimization Score',       'max' => 40, 'color' => 'bg-cb-red'],
                        ['id' => 'bar-desc',  'label' => 'DS = Description Optimization Score', 'max' => 30, 'color' => 'bg-cb-accent'],
                        ['id' => 'bar-tags',  'label' => 'GS = Tag Optimization Score',        'max' => 20, 'color' => 'bg-cb-purple'],
                        ['id' => 'bar-thumb', 'label' => 'MS = Thumbnail Optimization Score',   'max' => 10, 'color' => 'bg-cb-yellow'],
                        ['id' => 'bar-keyword', 'label' => 'KS = Keyword Relevance Score',   'max' => 10, 'color' => 'bg-emerald-500'],
                    ];
                    @endphp
                    @foreach($subScores as $s)
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-cb-muted">{{ $s['label'] }}</span>
                            <span id="{{ $s['id'] }}-text" class="text-cb-text font-semibold">0 / {{ $s['max'] }}</span>
                        </div>
                        <div class="progress-bar">
                            <div id="{{ $s['id'] }}-fill" class="progress-fill {{ $s['color'] }}" style="width:0%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Audit Checklist --}}
            <div class="cb-card">
                <h2 class="text-sm font-bold text-cb-text mb-3">Audit Checklist</h2>
                <div id="audit-list" class="space-y-1.5 text-xs">
                    <p class="text-cb-muted text-xs italic">Fill in metadata fields to see your audit report...</p>
                </div>
            </div>

            {{-- Competitor Comparison (static mock) --}}
            <div class="cb-card">
                <h2 class="text-sm font-bold text-cb-text mb-3">Niche Benchmark</h2>
                <p class="text-xs text-cb-muted mb-3">How you compare to top creators in your niche.</p>
                <div class="space-y-2.5">
                    @php
                    $benchmarks = [
                        ['label' => 'Top 10% creators', 'pct' => 90, 'color' => 'bg-emerald-400'],
                        ['label' => 'Your channel',      'pct' => 73, 'color' => 'bg-cb-red'],
                        ['label' => 'Avg in niche',      'pct' => 55, 'color' => 'bg-cb-muted'],
                    ];
                    @endphp
                    @foreach($benchmarks as $b)
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-cb-muted">{{ $b['label'] }}</span>
                            <span class="text-cb-text font-semibold">{{ $b['pct'] }}</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill {{ $b['color'] }}" style="width: {{ $b['pct'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>


{{-- ===================================================================
     TAB: AI RECOMMENDATIONS
     =================================================================== --}}
<div data-panel="ai-recommend" class="tab-panel hidden p-4 md:p-6 slide-in-up">
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Generator Controls --}}
        <div class="xl:col-span-1 space-y-4">
            <div class="cb-card space-y-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cb-accent to-cb-purple flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-cb-text">AI Content Generator</h2>
                        <p class="text-[10px] text-cb-muted">Powered by OpenAI GPT (Mock)</p>
                    </div>
                </div>

                <div>
                    <label class="cb-label" for="ai-topic">Video Topic / Main Keyword</label>
                    <input type="text" id="ai-topic" class="cb-input text-xs" placeholder="e.g. Street food tour Davao City 2025" />
                </div>

                <div>
                    <label class="cb-label" for="ai-niche">Creator Niche / Category</label>
                    <select id="ai-niche" class="cb-input text-xs appearance-none" style="background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236B7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 1rem; padding-right: 2.5rem;">
                        <option value="">Select a niche...</option>
                        <option value="travel">Travel & Lifestyle</option>
                        <option value="food">Food & Cooking</option>
                        <option value="tech">Tech & Gadgets</option>
                        <option value="education">Education & Tutorial</option>
                        <option value="gaming">Gaming</option>
                        <option value="vlog">Daily Vlog</option>
                        <option value="fitness">Fitness & Health</option>
                        <option value="business">Business & Finance</option>
                    </select>
                </div>

                <div>
                    <label class="cb-label" for="ai-audience">Target Audience</label>
                    <input type="text" id="ai-audience" class="cb-input text-xs" placeholder="e.g. Students, small entrepreneurs, Filipinos" />
                </div>

                <div>
                    <label class="cb-label">Generate</label>
                    <div class="grid grid-cols-2 gap-2">
                        @php
                        $genTypes = ['Titles', 'Descriptions', 'Tags', 'Content Ideas'];
                        @endphp
                        @foreach($genTypes as $gtype)
                        <label class="flex items-center gap-2 cursor-pointer p-2 rounded-lg bg-cb-surface-2 hover:bg-cb-surface-3 transition-colors border border-cb-border">
                            <input type="checkbox" class="ai-gen-check accent-cb-red w-3 h-3 rounded" value="{{ strtolower($gtype) }}" checked />
                            <span class="text-xs text-cb-text font-medium">{{ $gtype }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <button onclick="generateAI()" class="btn-accent w-full text-sm" id="ai-gen-btn">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Generate Suggestions
                </button>
            </div>

            {{-- Trending in Your Niche --}}
            <div class="cb-card">
                <h2 class="text-sm font-bold text-cb-text mb-3">🔥 Trending in Philippines</h2>
                <div class="space-y-2">
                    @php
                    $trending = ['Davao City 2025 travel guide', 'Budget vlogger setup Philippines', 'How to grow YouTube fast PH', 'Street food tour Manila vs Davao', 'Pinoy entrepreneur story'];
                    @endphp
                    @foreach($trending as $i => $trend)
                    <button class="w-full text-left flex items-center gap-2.5 p-2 rounded-lg hover:bg-cb-surface-2 transition-colors group" onclick="useAsTopic('{{ $trend }}')">
                        <span class="w-4 h-4 rounded flex-shrink-0 bg-cb-red/10 text-cb-red text-[9px] font-bold flex items-center justify-center">{{ $i + 1 }}</span>
                        <span class="text-xs text-cb-muted group-hover:text-cb-text transition-colors truncate">{{ $trend }}</span>
                    </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Generated Results --}}
        <div class="xl:col-span-2 space-y-4">

            {{-- Empty State --}}
            <div id="ai-empty-state" class="cb-card flex flex-col items-center justify-center py-16 text-center">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cb-accent/20 to-cb-purple/20 flex items-center justify-center mb-4 border border-cb-accent/20">
                    <svg class="w-8 h-8 text-cb-accent" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                </div>
                <p class="text-sm font-semibold text-cb-text mb-1">Ready to Generate</p>
                <p class="text-xs text-cb-muted max-w-xs">Enter a video topic and niche, then click <strong class="text-cb-accent">"Generate Suggestions"</strong> to get AI-powered titles, descriptions, tags & content ideas.</p>
            </div>

            {{-- Skeleton Loading (hidden by default) --}}
            <div id="ai-skeleton" class="hidden space-y-4">
                @for($i = 0; $i < 3; $i++)
                <div class="cb-card space-y-3">
                    <div class="skeleton h-4 w-32"></div>
                    <div class="skeleton h-3 w-full"></div>
                    <div class="skeleton h-3 w-5/6"></div>
                    <div class="skeleton h-3 w-4/6"></div>
                </div>
                @endfor
            </div>

            {{-- Results (hidden by default) --}}
            <div id="ai-results" class="hidden space-y-4">

                {{-- AI Titles --}}
                <div class="cb-card" id="ai-titles-card">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-bold text-cb-text flex items-center gap-2">
                            <span class="badge badge-red">Title</span> Optimized Title Suggestions
                        </h3>
                        <span class="text-[10px] text-cb-muted">Click to copy</span>
                    </div>
                    <div id="ai-titles-list" class="space-y-2"></div>
                </div>

                {{-- AI Description --}}
                <div class="cb-card" id="ai-desc-card">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-bold text-cb-text flex items-center gap-2">
                            <span class="badge badge-blue">Desc</span> Description Template
                        </h3>
                        <button onclick="copyText('ai-desc-text')" class="text-[10px] text-cb-accent hover:underline">Copy All</button>
                    </div>
                    <div id="ai-desc-text" class="text-xs text-cb-muted leading-relaxed whitespace-pre-wrap bg-cb-surface-2 rounded-xl p-3 border border-cb-border"></div>
                </div>

                {{-- AI Tags --}}
                <div class="cb-card" id="ai-tags-card">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-bold text-cb-text flex items-center gap-2">
                            <span class="badge badge-purple">Tags</span> Recommended Tags
                        </h3>
                        <button onclick="copyTagsToSEO()" class="text-[10px] text-cb-accent hover:underline">Send to SEO Scorer →</button>
                    </div>
                    <div id="ai-tags-list" class="flex flex-wrap gap-2"></div>
                </div>

                {{-- AI Content Ideas --}}
                <div class="cb-card" id="ai-ideas-card">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-bold text-cb-text flex items-center gap-2">
                            <span class="badge badge-yellow">Ideas</span> Content Inspiration
                        </h3>
                    </div>
                    <div id="ai-ideas-list" class="space-y-2"></div>
                </div>

            </div>
        </div>
    </div>
</div>


{{-- ===================================================================
     TAB: SETTINGS
     =================================================================== --}}
<div data-panel="settings" class="tab-panel hidden p-4 md:p-6 slide-in-up">
    <div class="max-w-2xl mx-auto space-y-5">

        {{-- Appearance --}}
        <div class="cb-card space-y-4">
            <div class="flex items-center gap-2 border-b border-cb-border pb-3 mb-1">
                <svg class="w-4 h-4 text-cb-accent" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                <h2 class="text-sm font-bold text-cb-text">Appearance</h2>
            </div>

            {{-- Theme cards --}}
            <div>
                <p class="cb-label mb-2">Theme Mode</p>
                <div class="grid grid-cols-2 gap-3">
                    <button id="theme-card-dark" onclick="setThemeCard('dark')"
                        class="theme-card p-4 rounded-xl border-2 border-cb-accent bg-[#0E0F14] flex flex-col items-center gap-2 cursor-pointer transition-all">
                        <div class="w-full h-12 rounded-lg bg-[#14161E] border border-[#252838] flex items-end px-2 pb-1.5 gap-1">
                            <div class="h-4 w-8 rounded bg-[#252838]"></div>
                            <div class="h-3 flex-1 rounded bg-[#1C1F2B]"></div>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-cb-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                            <span class="text-xs font-semibold text-gray-300">Dark Mode</span>
                        </div>
                    </button>
                    <button id="theme-card-light" onclick="setThemeCard('light')"
                        class="theme-card p-4 rounded-xl border-2 border-transparent bg-[#F4F6FB] flex flex-col items-center gap-2 cursor-pointer transition-all hover:border-gray-300">
                        <div class="w-full h-12 rounded-lg bg-white border border-[#DDE3F0] flex items-end px-2 pb-1.5 gap-1">
                            <div class="h-4 w-8 rounded bg-[#E8EDF7]"></div>
                            <div class="h-3 flex-1 rounded bg-[#F0F3FA]"></div>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span class="text-xs font-semibold text-gray-500">Light Mode</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>

        {{-- API Connections --}}
        @if(auth()->user()->is_super_admin)
        <div class="cb-card space-y-4">
            <div class="flex items-center gap-2 border-b border-cb-border pb-3 mb-1">
                <svg class="w-4 h-4 text-cb-accent" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                <h2 class="text-sm font-bold text-cb-text">API Connections</h2>
            </div>

            {{-- YouTube API --}}
            <div class="p-3.5 rounded-xl bg-cb-surface-2 border border-cb-border">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-cb-red/15 flex items-center justify-center">
                            <svg class="w-4 h-4 text-cb-red" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.2 8.2 0 0 0 4.8 1.54V6.78a4.85 4.85 0 0 1-1.03-.09z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-cb-text">YouTube Data API v3</p>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span class="text-[10px] text-emerald-400 font-medium">Mock Connected</span>
                            </div>
                        </div>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" checked id="yt-api-toggle" onchange="saveApiSetting('yt')">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <label class="cb-label" for="yt-api-key">API Key</label>
                <div class="flex gap-2">
                    <input type="password" id="yt-api-key" class="cb-input text-xs flex-1" value="AIzaSy••••••••••••••••••••••••••••••••" placeholder="Enter YouTube API Key..." />
                    <button class="btn-secondary text-xs px-3" onclick="testApiKey('yt')">Test</button>
                </div>
            </div>

            {{-- OpenAI API --}}
            <div class="p-3.5 rounded-xl bg-cb-surface-2 border border-cb-border">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-cb-accent/15 flex items-center justify-center">
                            <svg class="w-4 h-4 text-cb-accent" fill="currentColor" viewBox="0 0 24 24"><path d="M22.282 9.821a5.985 5.985 0 0 0-.516-4.91 6.046 6.046 0 0 0-6.51-2.9A6.065 6.065 0 0 0 4.981 4.18a5.985 5.985 0 0 0-3.998 2.9 6.046 6.046 0 0 0 .743 7.097 5.98 5.98 0 0 0 .51 4.911 6.051 6.051 0 0 0 6.515 2.9A5.985 5.985 0 0 0 13.26 24a6.056 6.056 0 0 0 5.772-4.206 5.99 5.99 0 0 0 3.997-2.9 6.056 6.056 0 0 0-.747-7.073zM13.26 22.43a4.476 4.476 0 0 1-2.876-1.04l.141-.081 4.779-2.758a.795.795 0 0 0 .392-.681v-6.737l2.02 1.168a.071.071 0 0 1 .038.052v5.583a4.504 4.504 0 0 1-4.494 4.494zM3.6 18.304a4.47 4.47 0 0 1-.535-3.014l.142.085 4.783 2.759a.771.771 0 0 0 .78 0l5.843-3.369v2.332a.08.08 0 0 1-.033.062L9.74 19.95a4.5 4.5 0 0 1-6.14-1.646zM2.34 7.896a4.485 4.485 0 0 1 2.366-1.973V11.6a.766.766 0 0 0 .388.676l5.815 3.355-2.02 1.168a.076.076 0 0 1-.071 0l-4.83-2.786A4.504 4.504 0 0 1 2.34 7.872zm16.597 3.855l-5.843-3.369 2.02-1.168a.076.076 0 0 1 .071 0l4.83 2.791a4.494 4.494 0 0 1-.676 8.105v-5.678a.79.79 0 0 0-.402-.681zm2.01-3.023l-.141-.085-4.774-2.782a.776.776 0 0 0-.785 0L9.409 9.23V6.897a.066.066 0 0 1 .028-.061l4.83-2.787a4.5 4.5 0 0 1 6.68 4.66zm-12.64 4.135l-2.02-1.164a.08.08 0 0 1-.038-.057V6.075a4.5 4.5 0 0 1 7.375-3.453l-.142.08L8.704 5.46a.795.795 0 0 0-.393.681zm1.097-2.365l2.602-1.5 2.607 1.5v2.999l-2.597 1.5-2.607-1.5z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-cb-text">OpenAI GPT-4o</p>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-cb-yellow animate-pulse"></span>
                                <span class="text-[10px] text-cb-yellow font-medium">Mock Mode – Add Key to Enable</span>
                            </div>
                        </div>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="openai-toggle" onchange="saveApiSetting('openai')">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <label class="cb-label" for="openai-api-key">API Key</label>
                <div class="flex gap-2">
                    <input type="password" id="openai-api-key" class="cb-input text-xs flex-1" placeholder="sk-proj-••••••••••••••••••••••••••" />
                    <button class="btn-secondary text-xs px-3" onclick="testApiKey('openai')">Test</button>
                </div>
            </div>
        </div>
        @else
        <div class="cb-card space-y-4">
            <div class="flex items-center gap-2 border-b border-cb-border pb-3 mb-1">
                <svg class="w-4 h-4 text-cb-red" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <h2 class="text-sm font-bold text-cb-text">API Connections</h2>
            </div>
            <div class="p-4 rounded-xl bg-cb-red/10 border border-cb-red/20 flex flex-col gap-2">
                <p class="text-xs font-semibold text-cb-red">Access Restricted</p>
                <p class="text-xs text-cb-muted leading-relaxed">
                    API Connection settings and keys are restricted to Super Administrators only. Please contact your system administrator to update YouTube or OpenAI API credentials.
                </p>
            </div>
        </div>
        @endif

        {{-- Notification Preferences --}}
        <div class="cb-card space-y-4">
            <div class="flex items-center gap-2 border-b border-cb-border pb-3 mb-1">
                <svg class="w-4 h-4 text-cb-accent" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <h2 class="text-sm font-bold text-cb-text">Notifications</h2>
            </div>
            @php
            $notifs = [
                ['id' => 'notif-seo',     'label' => 'SEO Score Drops Below 60',  'desc' => 'Get alerted when a video underperforms.'],
                ['id' => 'notif-weekly',  'label' => 'Weekly Performance Report',  'desc' => 'Receive a summary every Monday.'],
                ['id' => 'notif-trends',  'label' => 'Trending Topic Alerts',      'desc' => 'Get notified when a trend matches your niche.'],
            ];
            @endphp
            @foreach($notifs as $n)
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-cb-text">{{ $n['label'] }}</p>
                    <p class="text-[10px] text-cb-muted mt-0.5">{{ $n['desc'] }}</p>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" id="{{ $n['id'] }}" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            @endforeach
        </div>

        {{-- Account Info --}}
        <div class="cb-card space-y-4">
            <div class="flex items-center gap-2 border-b border-cb-border pb-3 mb-1">
                <svg class="w-4 h-4 text-cb-accent" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <h2 class="text-sm font-bold text-cb-text">Account Information</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="cb-label" for="settings-name">Full Name</label>
                    <input type="text" id="settings-name" class="cb-input text-xs" value="{{ auth()->user()->name }}" readonly />
                </div>
                <div>
                    <label class="cb-label" for="settings-email">Email Address</label>
                    <input type="email" id="settings-email" class="cb-input text-xs" value="{{ auth()->user()->email }}" readonly />
                </div>
                <div>
                    <label class="cb-label" for="settings-channel">YouTube Channel</label>
                    <input type="text" id="settings-channel" class="cb-input text-xs" value="{{ auth()->user()->is_super_admin ? '@adminboost' : '@juandcreates' }}" readonly />
                </div>
                <div>
                    <label class="cb-label" for="settings-niche">Primary Niche</label>
                    <input type="text" id="settings-niche" class="cb-input text-xs" value="{{ auth()->user()->is_super_admin ? 'Platform Operations' : 'Travel & Lifestyle' }}" readonly />
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button class="btn-primary text-xs" onclick="showToast('Profile settings are managed via Google authentication.', 'info')">Close Profile</button>
            </div>
        </div>
    </div>
</div>

{{-- ===================================================================
     TOAST NOTIFICATION
     =================================================================== --}}
<div id="toast" class="fixed bottom-6 right-6 z-50 hidden flex items-center gap-3 px-4 py-3 rounded-xl shadow-2xl border transition-all duration-300 min-w-[240px]">
    <svg id="toast-icon" class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"></svg>
    <p id="toast-msg" class="text-sm font-medium text-cb-text flex-1"></p>
    <button onclick="hideToast()" class="text-cb-muted hover:text-cb-text ml-1">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
</div>

{{-- ===================================================================
     TAB: ADMIN PANEL (ACCOUNTS MONITOR)
     =================================================================== --}}
@if(auth()->user()->is_super_admin)
@php
    $users = \App\Models\User::all();
    $totalUsers = $users->count();
    $activeSubs = $users->filter(fn($u) => $u->subscription_status === 'active' && !$u->is_super_admin)->count();
    $mrr = $users->sum(function($u) {
        if ($u->subscription_status !== 'active' || $u->is_super_admin) return 0;
        if ($u->subscription_tier === 'pro') return 19;
        if ($u->subscription_tier === 'premium') return 49;
        return 0;
    });
@endphp
<div data-panel="admin" class="tab-panel hidden p-4 md:p-6 space-y-6 slide-in-up">
    
    {{-- Metrics Row --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        {{-- Total Users --}}
        <div class="cb-card flex items-center justify-between">
            <div>
                <p class="text-[10px] text-cb-muted uppercase tracking-[0.2em] mb-1">Total Registered Users</p>
                <h3 class="text-2xl font-bold text-cb-text" id="admin-metric-users">{{ $totalUsers }}</h3>
                <p class="text-[10px] text-cb-muted mt-1">Platform capacity monitor</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-cb-purple/10 flex items-center justify-center text-cb-purple">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>

        {{-- Active Subscriptions --}}
        <div class="cb-card flex items-center justify-between">
            <div>
                <p class="text-[10px] text-cb-muted uppercase tracking-[0.2em] mb-1">Active Subscriptions</p>
                <h3 class="text-2xl font-bold text-cb-text" id="admin-metric-subs">{{ $activeSubs }}</h3>
                <p class="text-[10px] text-emerald-400 mt-1">Free tier excluded</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        {{-- Monthly Revenue --}}
        <div class="cb-card flex items-center justify-between">
            <div>
                <p class="text-[10px] text-cb-muted uppercase tracking-[0.2em] mb-1">Projected MRR</p>
                <h3 class="text-2xl font-bold text-cb-text" id="admin-metric-mrr">${{ number_format($mrr) }}</h3>
                <p class="text-[10px] text-cb-accent mt-1">Based on active plans</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-cb-accent/10 flex items-center justify-center text-cb-accent">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1m-4-6h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    {{-- Users List Card --}}
    <div class="cb-card">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-sm font-bold text-cb-text">User Accounts Directory</h2>
                <p class="text-xs text-cb-muted">Monitor and modify roles, subscription plans, or status of all users.</p>
            </div>
            <div class="relative">
                <input type="search" id="user-search" oninput="filterUsersTable()" placeholder="Search users by name or email..." class="cb-input text-xs pl-8 pr-3 py-1.5 w-60 rounded-full" />
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-cb-muted">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[700px]" id="users-table">
                <thead>
                    <tr class="border-b border-cb-border text-left">
                        <th class="text-xs text-cb-muted font-semibold pb-3 pr-4">User Details</th>
                        <th class="text-xs text-cb-muted font-semibold pb-3 px-3">Role</th>
                        <th class="text-xs text-cb-muted font-semibold pb-3 px-3">Billing Plan</th>
                        <th class="text-xs text-cb-muted font-semibold pb-3 px-3">Status</th>
                        <th class="text-xs text-cb-muted font-semibold pb-3 px-3">Registration Date</th>
                        <th class="text-right text-xs text-cb-muted font-semibold pb-3 pl-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cb-border text-left">
                    @foreach($users as $user)
                    <tr class="user-row group hover:bg-cb-surface-2/40 transition-colors" data-search-name="{{ strtolower($user->name) }}" data-search-email="{{ strtolower($user->email) }}">
                        <td class="py-3.5 pr-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-cb-red/20 to-cb-accent/20 flex items-center justify-center text-xs font-bold text-cb-text">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-cb-text">{{ $user->name }}</p>
                                    <p class="text-[10px] text-cb-muted">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-3">
                            @if($user->is_super_admin)
                                <span class="badge badge-purple text-[9px]">Admin</span>
                            @else
                                <span class="badge text-[9px] bg-cb-surface-3 text-cb-muted border border-cb-border">User</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3">
                            @if($user->subscription_tier === 'pro')
                                <span class="badge badge-green text-[9px]">Pro ($19/mo)</span>
                            @elseif($user->subscription_tier === 'premium')
                                <span class="badge badge-blue text-[9px]">Premium ($49/mo)</span>
                            @else
                                <span class="badge text-[9px] bg-cb-surface-3 text-cb-muted border border-cb-border">Free ($0/mo)</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3">
                            @if($user->subscription_status === 'active')
                                <span class="badge badge-green text-[9px] animate-pulse">Active</span>
                            @else
                                <span class="badge badge-red text-[9px]">Expired</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 text-xs text-cb-muted font-medium">
                            {{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}
                        </td>
                        <td class="py-3.5 pl-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button onclick="openEditModal({{ json_encode($user) }})" class="text-cb-accent hover:text-white text-xs font-semibold px-2.5 py-1 rounded-lg hover:bg-cb-accent/10 transition-colors">
                                    Edit
                                </button>
                                @if($user->id !== auth()->id())
                                <button onclick="deleteUserAccount({{ $user->id }}, '{{ addslashes($user->name) }}')" class="text-cb-red hover:text-white text-xs font-semibold px-2.5 py-1 rounded-lg hover:bg-cb-red/10 transition-colors">
                                    Delete
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Dynamic Edit User Modal --}}
<div id="edit-user-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="cb-card w-full max-w-md space-y-4 slide-in-up">
        <div class="flex items-center justify-between border-b border-cb-border pb-3">
            <h3 class="text-sm font-bold text-cb-text">Modify User Settings</h3>
            <button onclick="closeEditModal()" class="text-cb-muted hover:text-cb-text">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        
        <form id="edit-user-form" class="space-y-4" onsubmit="saveUserChanges(event)">
            @csrf
            <input type="hidden" id="edit-user-id" />
            
            <div>
                <label class="cb-label">User Profile</label>
                <div class="p-3 rounded-lg bg-cb-surface-2 border border-cb-border text-left">
                    <p class="text-xs font-semibold text-cb-text" id="edit-user-name"></p>
                    <p class="text-[10px] text-cb-muted" id="edit-user-email"></p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="cb-label" for="edit-user-role">Role</label>
                    <select id="edit-user-role" class="cb-input text-xs">
                        <option value="0">Standard User</option>
                        <option value="1">Super Admin</option>
                    </select>
                </div>
                <div>
                    <label class="cb-label" for="edit-user-status">Status</label>
                    <select id="edit-user-status" class="cb-input text-xs">
                        <option value="active">Active</option>
                        <option value="expired">Expired</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="cb-label" for="edit-user-plan">Billing Plan</label>
                <select id="edit-user-plan" class="cb-input text-xs">
                    <option value="free">Free ($0/mo)</option>
                    <option value="pro">Pro ($19/mo)</option>
                    <option value="premium">Premium ($49/mo)</option>
                </select>
            </div>

            <div class="flex gap-2 justify-end pt-2 border-t border-cb-border">
                <button type="button" onclick="closeEditModal()" class="btn-secondary text-xs py-2 px-3">Cancel</button>
                <button type="submit" class="btn-primary text-xs py-2 px-4">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endif
</div>

@endsection

@push('scripts')
<script>
// =======================================================================
// SEO SCORING ENGINE
// =======================================================================
function calcSeo() {
    const title = document.getElementById('meta-title').value.trim();
    const desc  = document.getElementById('meta-desc').value.trim();
    const tags  = document.getElementById('meta-tags').value.trim();
    const thumb = document.getElementById('meta-thumb').value.trim();

    // ---- Keyword scoring (10 pts) ----
    let keywordScore = 0;
    const keywordHints = [];
    const keywordTerms = title.toLowerCase().split(/[^a-z0-9]+/).filter(Boolean);
    const primaryKeyword = keywordTerms[0] || '';

    if (primaryKeyword && desc.toLowerCase().includes(primaryKeyword)) {
        keywordScore += 5;
        keywordHints.push({ok: true, msg: 'The main keyword appears in the description'});
    } else if (primaryKeyword) {
        keywordHints.push({ok: false, msg: 'Repeat the main keyword in the description to improve relevance'});
    } else {
        keywordHints.push({ok: false, msg: 'Type a main keyword in the title first'});
    }

    if (primaryKeyword && tags.toLowerCase().includes(primaryKeyword)) {
        keywordScore += 5;
        keywordHints.push({ok: true, msg: 'The main keyword also appears in your tags'});
    } else if (primaryKeyword) {
        keywordHints.push({ok: false, msg: 'Add the main keyword to your tags as well'});
    }
    keywordScore = Math.min(10, keywordScore);

    // ---- Title scoring (40 pts) ----
    let titleScore = 0;
    const titleLen = title.length;
    const titleWords = title.split(/\s+/).filter(Boolean);
    const titleHints = [];

    // char count badge
    document.getElementById('title-char-count').textContent = `${titleLen}/100`;

    if (titleLen >= 40 && titleLen <= 70) { titleScore += 15; titleHints.push({ok: true,  msg: `Good title length (${titleLen} chars)`}); }
    else if (titleLen > 0) {
        if (titleLen < 40) titleHints.push({ok: false, msg: `Keep the title a bit longer. Aim for about 40–70 characters.`});
        else               titleHints.push({ok: false, msg: `Shorten the title slightly. Aim for about 40–70 characters.`});
        titleScore += 5;
    }
    if (title.match(/\d{4}/))     { titleScore += 5;  titleHints.push({ok: true,  msg: 'Adding a year makes the title feel more current'}); }
    if (/[A-Z]/.test(title[0]))   { titleScore += 5;  titleHints.push({ok: true,  msg: 'The title starts with a capital letter'}); }
    if (titleWords.length >= 5)   { titleScore += 5;  titleHints.push({ok: true,  msg: `Your title has ${titleWords.length} words, which is a good level of detail`}); }
    if (title.match(/\b(how|why|what|best|top|guide|tips|tutorial|review)\b/i)) {
        titleScore += 5; titleHints.push({ok: true, msg: 'This title uses a strong keyword-style word'});
    }
    if (titleWords.length > 0 && /[a-z]/i.test(titleWords[0])) {
        const firstWord = titleWords[0].toLowerCase();
        if (['how','why','best','top','what','get','make','learn'].includes(firstWord))
            titleHints.push({ok: true, msg: 'The main keyword appears near the beginning'});
    }
    if (title.includes('|') || title.includes('-'))
        { titleScore += 5; titleHints.push({ok: true, msg: 'Using a separator helps the title feel clearer'}); }
    else if (titleLen > 0)
        titleHints.push({ok: false, msg: 'Try adding a separator like | or - to make the title easier to read'});
    titleScore = Math.min(40, titleScore);

    // ---- Description scoring (30 pts) ----
    let descScore = 0;
    const descWords = desc.split(/\s+/).filter(Boolean);
    const descLen = descWords.length;
    const descHints = [];
    document.getElementById('desc-word-count').textContent = `${descLen} words`;

    if (descLen >= 250)      { descScore += 12; descHints.push({ok: true,  msg: `Great description length (${descLen} words). This gives more room for keywords.`}); }
    else if (descLen >= 150) { descScore += 8;  descHints.push({ok: true,  msg: `Good description length (${descLen} words). You can make it a bit richer.`}); }
    else if (descLen >= 80)  { descScore += 4;  descHints.push({ok: false, msg: `Your description is still short. Try to reach 250 words or more.`}); }
    else if (descLen > 0)    { descScore += 1;  descHints.push({ok: false, msg: `Add a little more detail. A longer description helps viewers and search.`}); }

    if (desc.match(/https?:\/\//))    { descScore += 4; descHints.push({ok: true,  msg: 'You added links, which helps viewers find more content'}); }
    else if (descLen > 0)               descHints.push({ok: false, msg: 'Add a link or timestamp to make the description more useful'});

    if (desc.match(/#\w+/))            { descScore += 4; descHints.push({ok: true,  msg: 'Hashtags are included, which can help discovery'}); }
    else if (descLen > 0)               descHints.push({ok: false, msg: 'Add 3–5 relevant hashtags at the end of the description'});

    if (title.length > 0 && desc.toLowerCase().includes(title.split(' ')[0].toLowerCase())) {
        descScore += 5; descHints.push({ok: true, msg: 'The main keyword appears in both the title and description'});
    } else if (descLen > 0 && title.length > 0) {
        descHints.push({ok: false, msg: 'Repeat the main keyword in the description to improve relevance'});
    }
    if (desc.match(/\d{1,2}:\d{2}/))  { descScore += 5; descHints.push({ok: true,  msg: 'Timestamps make the video easier to navigate'}); }
    else if (descLen > 0)               descHints.push({ok: false, msg: 'Add timestamps so viewers can jump to key parts quickly'});
    descScore = Math.min(30, descScore);

    // ---- Tags scoring (20 pts) ----
    let tagsScore = 0;
    const tagList = tags.split(',').map(t => t.trim()).filter(Boolean);
    const tagCharLen = tags.length;
    const tagsHints = [];
    document.getElementById('tag-char-count').textContent = `${tagCharLen}/500`;

    if (tagList.length >= 10)        { tagsScore += 8;  tagsHints.push({ok: true,  msg: `You added ${tagList.length} tags, which is a strong start`}); }
    else if (tagList.length >= 5)    { tagsScore += 4;  tagsHints.push({ok: false, msg: `You have ${tagList.length} tags. Try adding a few more for better coverage.`}); }
    else if (tagList.length > 0)     { tagsScore += 1;  tagsHints.push({ok: false, msg: `Add more tags so the video has broader reach.`}); }

    if (tagCharLen >= 350)           { tagsScore += 6;  tagsHints.push({ok: true,  msg: `You used ${tagCharLen}/500 characters, which is excellent.`}); }
    else if (tagCharLen >= 200)      { tagsScore += 3;  tagsHints.push({ok: false, msg: `You used ${tagCharLen}/500 characters. Add a few more relevant tags.`}); }
    else if (tagCharLen > 0)         tagsHints.push({ok: false, msg: `Try to use more of the 500-character tag space for better targeting.`});

    const longTailTags = tagList.filter(t => t.split(' ').length >= 3);
    if (longTailTags.length >= 3)    { tagsScore += 6;  tagsHints.push({ok: true,  msg: `${longTailTags.length} niche tags were found, which helps reach the right audience`}); }
    else if (tagList.length > 0)     tagsHints.push({ok: false, msg: 'Add a few longer, more specific tags to target niche viewers'});
    tagsScore = Math.min(20, tagsScore);

    // ---- Thumbnail scoring (10 pts) ----
    let thumbScore = 0;
    const thumbHints = [];
    if (thumb.length > 0) {
        if (/[A-Z]{2,}/.test(thumb))     { thumbScore += 4; thumbHints.push({ok: true,  msg: 'The thumbnail text uses bold, high-contrast words'}); }
        else                               thumbHints.push({ok: false, msg: 'Try using a few uppercase words to make the thumbnail stand out'});
        if (thumb.split(' ').length <= 5) { thumbScore += 3; thumbHints.push({ok: true,  msg: 'The thumbnail text is short and easy to read'}); }
        else                               thumbHints.push({ok: false, msg: 'Keep the thumbnail text short so it is easier to read quickly'});
        if (thumb.match(/\d/))            { thumbScore += 3; thumbHints.push({ok: true,  msg: 'A number helps the thumbnail feel more specific and clickable'}); }
        else                               thumbHints.push({ok: false, msg: 'Add a number to make the thumbnail feel more interesting'}); 
    } else {
        thumbHints.push({ok: false, msg: 'Add thumbnail text to improve click-through potential'});
    }
    thumbScore = Math.min(10, thumbScore);

    // ---- Total ----
    const total = titleScore + descScore + tagsScore + thumbScore + keywordScore;
    updateScoreUI(total, titleScore, descScore, tagsScore, thumbScore, keywordScore, titleHints, descHints, tagsHints, thumbHints, keywordHints);
}

function updateScoreUI(total, t, d, tg, th, ks, tHints, dHints, tgHints, thHints, kHints) {
    // Main ring
    const ring = document.getElementById('seo-ring');
    const circumference = 439.8;
    const offset = circumference - (total / 100) * circumference;
    ring.style.strokeDashoffset = offset;

    document.getElementById('seo-total-score').textContent = total;

    // Grade label
    const gradeEl = document.getElementById('seo-grade-label');
    let gradeClass, gradeText;
    if (total >= 75) { gradeClass = 'badge-green';  gradeText = '🏆 Well Optimized'; }
    else if (total >= 60) { gradeClass = 'badge-blue';   gradeText = '👍 Moderately Optimized'; }
    else if (total >= 40) { gradeClass = 'badge-yellow'; gradeText = '⚠️ Needs Improvement'; }
    else { gradeClass = 'badge-red'; gradeText = '🔴 Poorly Optimized'; }
    gradeEl.className = `mt-1 badge ${gradeClass} text-[10px]`;
    gradeEl.textContent = gradeText;

    // Sub-scores
    const subs = [
        {id: 'bar-title', val: t, max: 40},
        {id: 'bar-desc',  val: d, max: 30},
        {id: 'bar-tags',  val: tg, max: 20},
        {id: 'bar-thumb', val: th, max: 10},
        {id: 'bar-keyword', val: ks, max: 10},
    ];
    subs.forEach(s => {
        document.getElementById(s.id + '-text').textContent = `${s.val} / ${s.max}`;
        document.getElementById(s.id + '-fill').style.width = `${(s.val / s.max) * 100}%`;
    });

    // Badges on form fields
    document.getElementById('title-score-badge').textContent = `${t}/40`;
    document.getElementById('desc-score-badge').textContent  = `${d}/30`;
    document.getElementById('tags-score-badge').textContent  = `${tg}/20`;
    document.getElementById('thumb-score-badge').textContent = `${th}/10`;
    document.getElementById('keyword-score-badge').textContent = `${ks}/10`;

    const badgeClass = score => {
        const pct = parseInt(score.split('/')[0]) / parseInt(score.split('/')[1]) * 100;
        if (pct >= 75) return 'badge-green';
        if (pct >= 50) return 'badge-blue';
        if (pct >= 25) return 'badge-yellow';
        return 'badge-red';
    };
    ['title-score-badge','desc-score-badge','tags-score-badge','thumb-score-badge','keyword-score-badge'].forEach(id => {
        const el = document.getElementById(id);
        el.className = `badge ${badgeClass(el.textContent)} text-[9px]`;
    });

    // Hints
    renderHints('title-hints', tHints);
    renderHints('desc-hints',  dHints);
    renderHints('tags-hints',  tgHints);
    renderHints('thumb-hints', thHints);
    renderHints('keyword-hints', kHints);

    // Audit checklist
    renderAudit([...tHints, ...dHints, ...tgHints, ...thHints, ...kHints]);
}

function renderHints(containerId, hints) {
    const el = document.getElementById(containerId);
    if (!hints.length) { el.innerHTML = ''; return; }
    el.innerHTML = hints.map(h => `
        <div class="flex items-start gap-1.5 rounded-lg border border-cb-border/70 bg-cb-surface-2/70 px-2 py-1.5">
            <svg class="w-3.5 h-3.5 mt-0.5 flex-shrink-0 ${h.ok ? 'text-emerald-400' : 'text-cb-red'}" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                ${h.ok ? '<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>' : '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>'}
            </svg>
            <span class="text-[10px] leading-relaxed ${h.ok ? 'text-emerald-400' : 'text-cb-muted'}">${h.msg}</span>
        </div>`).join('');
}

function renderAudit(allHints) {
    const el = document.getElementById('audit-list');
    if (!allHints.length) { el.innerHTML = '<p class="text-cb-muted text-xs italic">Fill in metadata fields to see your audit report...</p>'; return; }
    const passed = allHints.filter(h => h.ok).length;
    const total  = allHints.length;
    el.innerHTML = `
        <div class="flex items-center justify-between mb-2 pb-2 border-b border-cb-border">
            <span class="text-xs font-semibold text-cb-text">What to improve next</span>
            <span class="badge ${passed === total ? 'badge-green' : passed >= total*0.6 ? 'badge-blue' : 'badge-yellow'} text-[9px]">${passed}/${total} done</span>
        </div>
        <p class="text-[10px] text-cb-muted mb-2">Here is the simplest next step for each area:</p>
        ${allHints.map(h => `
        <div class="flex items-start gap-2 py-1">
            <div class="w-3.5 h-3.5 rounded-full flex-shrink-0 mt-0.5 flex items-center justify-center ${h.ok ? 'bg-emerald-500/20' : 'bg-red-500/20'}">
                <svg class="w-2 h-2 ${h.ok ? 'text-emerald-400' : 'text-red-400'}" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    ${h.ok ? '<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>' : '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>'}
                </svg>
            </div>
            <span class="text-[10px] ${h.ok ? 'text-emerald-400' : 'text-cb-muted'} leading-tight">${h.msg}</span>
        </div>`).join('')}`;
}

function runSampleSimulation() {
    const scenarios = [
        {
            topic: 'Davao City YouTube starter guide',
            score: '84/100',
            grade: 'Excellent',
            gradeValue: '92',
            forward: 'Davao City YouTube starter guide',
            tags: ['youtube seo', 'davao city vlog', 'beginner guide', 'content creator ph', 'viral title ideas', 'creator growth']
        },
        {
            topic: 'Local food review content strategy',
            score: '89/100',
            grade: 'Excellent',
            gradeValue: '94',
            forward: 'Local food review content strategy',
            tags: ['food review', 'local seo', 'video hooks', 'philippines content', 'creator growth', 'short-form strategy']
        },
        {
            topic: 'Budget camera setup for beginners',
            score: '78/100',
            grade: 'Good',
            gradeValue: '84',
            forward: 'Budget camera setup for beginners',
            tags: ['budget camera', 'youtube tech', 'philippines vlog', 'creator tips', 'seo tags', 'camera setup']
        }
    ];

    const sim = scenarios[Math.floor(Math.random() * scenarios.length)];
    const scoreEl = document.getElementById('sample-score');
    const gradeEl = document.getElementById('sample-grade');
    const topicEl = document.getElementById('sample-topic');
    const forwardEl = document.getElementById('sample-forward');
    const tagsEl = document.getElementById('sample-tags');

    if (scoreEl) scoreEl.textContent = sim.score;
    if (gradeEl) {
        gradeEl.textContent = sim.gradeValue;
        gradeEl.className = `badge ${sim.grade === 'Excellent' ? 'badge-green' : 'badge-blue'}`;
    }
    if (topicEl) topicEl.textContent = sim.topic;
    if (forwardEl) forwardEl.textContent = sim.forward;
    if (tagsEl) {
        tagsEl.innerHTML = sim.tags.map(tag => `<span class="rounded-full border border-cb-border bg-cb-surface px-2.5 py-1 text-[11px] text-cb-text">${tag}</span>`).join('');
    }

    showToast('Sample SEO simulation refreshed.', 'success');
}

function clearSeoForm() {
    ['meta-title','meta-desc','meta-tags','meta-thumb','meta-category','yt-url'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });
    calcSeo();
    showToast('Form cleared.', 'info');
}

function transferSeoToUpload() {
    const title = document.getElementById('meta-title').value.trim();
    const description = document.getElementById('meta-desc').value.trim();
    const tags = document.getElementById('meta-tags').value.trim();
    const category = document.getElementById('meta-category').value.trim();

    if (!title && !description && !tags && !category) {
        showToast('No SEO metadata available to transfer.', 'error');
        return;
    }

    const uploadTitle = document.getElementById('upload-title');
    const uploadDescription = document.getElementById('upload-description');
    const uploadTags = document.getElementById('upload-tags');
    const uploadCategory = document.getElementById('upload-category');

    if (uploadTitle) uploadTitle.value = title;
    if (uploadDescription) uploadDescription.value = description;
    if (uploadTags) uploadTags.value = tags;
    if (uploadCategory) uploadCategory.value = category;

    const preview = document.getElementById('upload-preview');
    if (preview) {
        preview.textContent = `${title || 'Untitled'} • ${category || 'General'} • transferred from SEO scorer`;
    }

    showToast('SEO metadata transferred to upload form.', 'success');
}

function updateUploadLabel() {
    const input = document.getElementById('upload-file');
    const label = document.getElementById('upload-file-label');
    if (label) {
        label.textContent = input && input.files && input.files[0] ? input.files[0].name : 'Choose a video file';
    }
}

function clearUploadForm() {
    ['upload-title','upload-category','upload-description','upload-tags'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });
    const fileInput = document.getElementById('upload-file');
    if (fileInput) fileInput.value = '';
    const label = document.getElementById('upload-file-label');
    if (label) label.textContent = 'Choose a video file';
    const preview = document.getElementById('upload-preview');
    if (preview) preview.textContent = 'No video uploaded yet.';
    showToast('Upload form reset.', 'info');
}

function handleUploadVideo(event) {
    event.preventDefault();

    const title = document.getElementById('upload-title').value.trim();
    const description = document.getElementById('upload-description').value.trim();
    const tags = document.getElementById('upload-tags').value.trim();
    const category = document.getElementById('upload-category').value.trim();
    const fileInput = document.getElementById('upload-file');
    const fileName = fileInput && fileInput.files && fileInput.files[0] ? fileInput.files[0].name : 'No file selected';

    if (!title || !description) {
        showToast('Please add a title and description before publishing.', 'error');
        return;
    }

    const preview = document.getElementById('upload-preview');
    if (preview) {
        preview.textContent = `${title} • ${category || 'General'} • ${fileName}`;
    }

    document.getElementById('meta-title').value = title;
    document.getElementById('meta-desc').value = description;
    document.getElementById('meta-tags').value = tags;
    document.getElementById('meta-thumb').value = category || 'uploaded-video';
    calcSeo();
    switchTab('seo-scorer');
    showToast('Video uploaded successfully. It is ready for SEO analysis.', 'success');
}

// ===================================================================
// MOCK VIDEO FETCH
// ===================================================================
const mockVideos = [
    {title: 'How to Start YouTube in Davao City 2025 | Complete Beginner Guide', desc: 'In this video, I show you exactly how to start a YouTube channel in Davao City as a complete beginner. Whether you\'re a student, freelancer, or small business owner, this guide is for you!\n\nTimestamps:\n0:00 - Introduction\n1:30 - Equipment setup\n5:00 - Channel setup\n10:00 - Your first video\n\nFollow me on:\nInstagram: https://instagram.com/juandcreates\nFacebook: https://facebook.com/juandcreates\n\n#YouTube #DavaoCity #ContentCreator #Vlog #SEO', tags: 'youtube tutorial, davao city, how to start youtube philippines, beginner guide, content creator ph, youtube seo, vlog davao, youtube tips 2025, social media marketing, earn online philippines', thumb: 'START YOUTUBE 2025'},
    {title: 'Best Budget Cameras for YouTube Beginners Philippines 2025', desc: 'Looking for the best camera setup on a budget in the Philippines? I tested 5 cameras under PHP 15,000 so you don\'t have to!\n\nTimestamps:\n0:00 - Why camera choice matters\n3:00 - Top 5 budget cameras\n15:00 - My recommendation\n\nCheck prices: https://shopee.ph/juandcreates\n\n#BudgetCamera #Philippines #YouTubeSetup #ContentCreator', tags: 'budget camera philippines, best camera for youtube, vlogging camera 2025, gopro philippines, iphone vlog, youtube setup budget, content creator philippines', thumb: '5 BEST CAMERAS UNDER 15K'},
];

function mockFetchVideo() {
    const mock = mockVideos[Math.floor(Math.random() * mockVideos.length)];
    document.getElementById('meta-title').value = mock.title;
    document.getElementById('meta-desc').value  = mock.desc;
    document.getElementById('meta-tags').value  = mock.tags;
    document.getElementById('meta-thumb').value = mock.thumb;
    calcSeo();
    showToast('Mock video metadata loaded!', 'success');
}

function loadVideoToScorer(title, score) {
    switchTab('seo-scorer');
    document.getElementById('meta-title').value = title;
    calcSeo();
    showToast('Video loaded into SEO Scorer!', 'success');
}

// ===================================================================
// AI RECOMMENDATION ENGINE (MOCK)
// ===================================================================
const aiTemplates = {
    titles: (topic, niche) => [
        `How to ${topic} in 2025 | Complete ${niche || 'Beginner'} Guide Philippines`,
        `I Tried ${topic} for 30 Days — Here's What Happened (Honest Review)`,
        `${topic} Tips NOBODY Talks About | ${niche || 'Creator'} Secrets Revealed`,
        `The ULTIMATE ${topic} Guide for Filipino Creators (Step-by-Step)`,
        `Stop Making These ${topic} Mistakes! Do THIS Instead | ${niche || 'Beginner'} Tips`,
    ],
    description: (topic, audience) => `Are you struggling with ${topic}? In this video, I break down everything you need to know as a ${audience || 'beginner'} content creator in the Philippines.

🎯 What you'll learn:
• The fundamentals of ${topic} explained simply
• Step-by-step action plan you can start today
• Common mistakes to avoid as a Filipino creator
• Tips specific to growing in Davao City and beyond

Whether you're a student, small entrepreneur, or aspiring influencer, this guide is designed specifically for you.

⏱️ Timestamps:
0:00 - Introduction & Why This Matters
2:00 - Understanding the Basics
8:00 - Step-by-Step Breakdown
18:00 - Pro Tips & Strategies
22:00 - Your Action Plan

📲 Follow & Connect:
Instagram → https://instagram.com/yourchannel
Facebook → https://facebook.com/yourchannel
TikTok → https://tiktok.com/@yourchannel

🔔 SUBSCRIBE for weekly content creation tips from Davao City!
👍 Like this video if it helped you!
💬 Comment below: What's your biggest challenge with ${topic}?

#${topic.replace(/\s+/g, '')} #Philippines #ContentCreator #YouTubeTips #DavaoCity #BeginnerGuide #${audience ? audience.replace(/\s+/g, '') : 'Creator'}`,
    tags: (topic) => [
        topic, `${topic} philippines`, `${topic} 2025`, `${topic} tutorial`,
        `${topic} for beginners`, `${topic} tips`, `how to ${topic}`,
        'youtube tips philippines', 'davao city vlog', 'content creator ph',
        'youtube seo', 'grow youtube channel', 'beginner youtube guide',
        'pinoy youtuber', 'youtube algorithm 2025', 'youtube monetization',
    ].slice(0, 15),
    ideas: (topic, niche) => [
        { icon: '🎬', title: `"I Tried ${topic} for 30 Days" challenge`, desc: `Document your journey with daily progress updates. High engagement format.` },
        { icon: '🎤', title: `Interview local ${niche || 'content'} creators in Davao`, desc: `Collaborate for cross-promotion and community-building content.` },
        { icon: '📊', title: `"${topic}: Philippines vs International" comparison`, desc: `Localized content performs 3x better for Filipino audiences.` },
        { icon: '💬', title: `Q&A / Myth-Busting video about ${topic}`, desc: `Answer audience questions — highly shareable and SEO-friendly format.` },
        { icon: '🛒', title: `Budget ${topic} guide for students Philippines`, desc: `Target your niche audience directly. Best-performing content type.` },
    ],
};

function generateAI() {
    const topic    = document.getElementById('ai-topic').value.trim();
    const niche    = document.getElementById('ai-niche').value;
    const audience = document.getElementById('ai-audience').value.trim();

    if (!topic) { showToast('Please enter a video topic first.', 'error'); return; }

    document.getElementById('ai-empty-state').classList.add('hidden');
    document.getElementById('ai-results').classList.add('hidden');
    document.getElementById('ai-skeleton').classList.remove('hidden');

    const btn = document.getElementById('ai-gen-btn');
    btn.disabled = true;
    btn.innerHTML = `<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Generating...`;

    setTimeout(() => {
        document.getElementById('ai-skeleton').classList.add('hidden');
        document.getElementById('ai-results').classList.remove('hidden');

        // Titles
        const titles = aiTemplates.titles(topic, niche);
        document.getElementById('ai-titles-list').innerHTML = titles.map((t, i) => `
            <div class="flex items-start gap-2 p-2.5 rounded-lg bg-cb-surface-2 border border-cb-border hover:border-cb-accent/40 transition-all cursor-pointer group"
                 onclick="copyToClipboard('${t.replace(/'/g,"\\'")}', this)">
                <span class="text-[10px] font-bold text-cb-muted mt-0.5 w-4 flex-shrink-0">${i+1}</span>
                <span class="text-xs text-cb-text flex-1 leading-relaxed group-hover:text-cb-accent transition-colors">${t}</span>
                <svg class="w-3.5 h-3.5 text-cb-muted group-hover:text-cb-accent flex-shrink-0 mt-0.5 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            </div>`).join('');

        // Description
        document.getElementById('ai-desc-text').textContent = aiTemplates.description(topic, audience);

        // Tags
        const tags = aiTemplates.tags(topic);
        document.getElementById('ai-tags-list').innerHTML = tags.map(tag =>
            `<span class="badge badge-purple cursor-pointer hover:bg-cb-purple/30 transition-colors" onclick="copyToClipboard('${tag}', this)">${tag}</span>`
        ).join('');

        // Ideas
        const ideas = aiTemplates.ideas(topic, niche);
        document.getElementById('ai-ideas-list').innerHTML = ideas.map(idea => `
            <div class="flex items-start gap-3 p-2.5 rounded-lg bg-cb-surface-2 border border-cb-border hover:border-cb-yellow/40 transition-all">
                <span class="text-lg flex-shrink-0">${idea.icon}</span>
                <div>
                    <p class="text-xs font-semibold text-cb-text mb-0.5">${idea.title}</p>
                    <p class="text-[10px] text-cb-muted leading-relaxed">${idea.desc}</p>
                </div>
            </div>`).join('');

        btn.disabled = false;
        btn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> Generate Suggestions`;
        showToast('AI suggestions generated!', 'success');
    }, 2200);
}

function prefillAI() {
    const title = document.getElementById('meta-title').value.trim();
    if (title) document.getElementById('ai-topic').value = title.substring(0, 60);
}

function copyTagsToSEO() {
    const tags = [...document.querySelectorAll('#ai-tags-list .badge')].map(el => el.textContent).join(', ');
    if (tags) {
        switchTab('seo-scorer');
        document.getElementById('meta-tags').value = tags;
        calcSeo();
        showToast('Tags sent to SEO Scorer!', 'success');
    }
}

function useAsTopic(trend) {
    document.getElementById('ai-topic').value = trend;
    showToast('Topic filled!', 'success');
}

// ===================================================================
// SETTINGS HELPERS
// ===================================================================
function setThemeCard(theme) {
    applyTheme(theme);
    const darkCard  = document.getElementById('theme-card-dark');
    const lightCard = document.getElementById('theme-card-light');
    if (theme === 'dark') {
        darkCard.style.borderColor  = '#4F8EF7';
        lightCard.style.borderColor = 'transparent';
    } else {
        darkCard.style.borderColor  = 'transparent';
        lightCard.style.borderColor = '#4F8EF7';
    }
    showToast(`${theme === 'dark' ? '🌙 Dark' : '☀️ Light'} mode enabled!`, 'success');
}

function saveApiSetting(type) {
    showToast(`${type === 'yt' ? 'YouTube' : 'OpenAI'} API ${event.target.checked ? 'enabled' : 'disabled'}.`, 'info');
}

function testApiKey(type) {
    showToast(`Testing ${type === 'yt' ? 'YouTube' : 'OpenAI'} API connection...`, 'info');
    setTimeout(() => showToast(`✅ ${type === 'yt' ? 'YouTube' : 'OpenAI'} API connected successfully! (Mock)`, 'success'), 1400);
}

// ===================================================================
// SUPER ADMIN HANDLERS
// ===================================================================
function filterUsersTable() {
    const q = document.getElementById('user-search').value.toLowerCase().trim();
    document.querySelectorAll('#users-table .user-row').forEach(row => {
        const name = row.dataset.searchName || '';
        const email = row.dataset.searchEmail || '';
        if (name.includes(q) || email.includes(q)) {
            row.classList.remove('hidden');
        } else {
            row.classList.add('hidden');
        }
    });
}

function openEditModal(user) {
    document.getElementById('edit-user-id').value = user.id;
    document.getElementById('edit-user-name').textContent = user.name;
    document.getElementById('edit-user-email').textContent = user.email;
    document.getElementById('edit-user-role').value = user.is_super_admin ? "1" : "0";
    document.getElementById('edit-user-status').value = user.subscription_status;
    document.getElementById('edit-user-plan').value = user.subscription_tier;
    
    document.getElementById('edit-user-modal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('edit-user-modal').classList.add('hidden');
}

function saveUserChanges(event) {
    event.preventDefault();
    const userId = document.getElementById('edit-user-id').value;
    const role = document.getElementById('edit-user-role').value;
    const status = document.getElementById('edit-user-status').value;
    const plan = document.getElementById('edit-user-plan').value;
    
    showToast('Saving changes...', 'info');
    
    fetch(`/admin/users/${userId}/update`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: JSON.stringify({
            is_super_admin: role === '1',
            subscription_status: status,
            subscription_tier: plan
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            closeEditModal();
            showToast(data.message, 'success');
            // Reload page to reflect MRR and database statistics updates
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message || 'Failed to update user.', 'error');
        }
    })
    .catch(err => {
        console.error(err);
        showToast('Network error while updating user details.', 'error');
    });
}

function deleteUserAccount(userId, userName) {
    if (confirm(`Are you sure you want to permanently delete the account of ${userName}?`)) {
        showToast(`Deleting user ${userName}...`, 'info');
        
        fetch(`/admin/users/${userId}/delete`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showToast(data.message || 'Failed to delete user.', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            showToast('Network error while deleting account.', 'error');
        });
    }
}

// ===================================================================
// UTILITY
// ===================================================================
function copyToClipboard(text, el) {
    navigator.clipboard.writeText(text).then(() => {
        showToast('Copied to clipboard!', 'success');
        if (el) { el.classList.add('border-emerald-400/40'); setTimeout(() => el.classList.remove('border-emerald-400/40'), 1000); }
    }).catch(() => showToast('Could not copy. Please copy manually.', 'error'));
}
function copyText(id) {
    const el = document.getElementById(id);
    if (el) copyToClipboard(el.textContent);
}

let toastTimer;
function showToast(msg, type = 'info') {
    const toast   = document.getElementById('toast');
    const iconEl  = document.getElementById('toast-icon');
    const msgEl   = document.getElementById('toast-msg');

    const configs = {
        success: { bg: 'bg-emerald-950/90 border-emerald-500/30', icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>', color: 'text-emerald-400' },
        error:   { bg: 'bg-red-950/90 border-red-500/30',         icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>', color: 'text-red-400' },
        info:    { bg: 'bg-blue-950/90 border-blue-500/30',        icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>', color: 'text-blue-400' },
    };
    const cfg = configs[type] || configs.info;
    toast.className = `fixed bottom-6 right-6 z-50 flex items-center gap-3 px-4 py-3 rounded-xl shadow-2xl border transition-all duration-300 min-w-[240px] ${cfg.bg}`;
    iconEl.className = `w-4 h-4 flex-shrink-0 ${cfg.color}`;
    iconEl.innerHTML = cfg.icon;
    msgEl.textContent = msg;
    toast.classList.remove('hidden');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(hideToast, 3500);
}
function hideToast() { document.getElementById('toast').classList.add('hidden'); }

// ===================================================================
// INIT: Sync theme card selection on load and load session flash messages
// ===================================================================
document.addEventListener('DOMContentLoaded', () => {
    const theme = localStorage.getItem('cb-theme') || 'dark';
    const darkCard  = document.getElementById('theme-card-dark');
    const lightCard = document.getElementById('theme-card-light');
    if (darkCard && lightCard) {
        darkCard.style.borderColor  = theme === 'dark'  ? '#4F8EF7' : 'transparent';
        lightCard.style.borderColor = theme === 'light' ? '#4F8EF7' : 'transparent';
    }
    
    // Check for PHP session toast flash messages
    @if(session()->has('toast_msg'))
        showToast("{{ session('toast_msg') }}", "{{ session('toast_type', 'info') }}");
    @endif
});
</script>
@endpush
