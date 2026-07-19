<!DOCTYPE html>
<html>
<head>
    <title>Supply Chain Risk Dashboard</title>
</head>
<body>

<h1>Supply Chain Risk Dashboard</h1>

<h2>Summary</h2>

<p>Total Countries : {{ $totalCountries }}</p>

<p>High Risk : {{ $highRisk }}</p>

<p>Medium Risk : {{ $mediumRisk }}</p>

<p>Low Risk : {{ $lowRisk }}</p>

<hr>

<h2>Latest News</h2>

@foreach($latestNews as $news)
    <p>
        <strong>{{ $news->title }}</strong><br>
        {{ $news->sentiment }}
    </p>
@endforeach

<hr>

<h2>Top Risk Countries</h2>

@foreach($topRiskCountries as $risk)

<p>

{{ $risk->country->name }}

-

{{ $risk->score }}

-

{{ $risk->level }}

</p>

@endforeach

</body>
</html>