<div id="alert-banner-container" @class([
    'flex flex-col gap-2',
    'mt-2' => count($alertBanners) > 0,
])>
    @foreach ($alertBanners as $alertBanner)
        {{ $alertBanner }}
    @endforeach
</div>
