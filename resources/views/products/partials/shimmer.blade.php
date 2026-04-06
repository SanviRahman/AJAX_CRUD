<div class="shimmer-table-card">
    <div class="shimmer-table-header">
        <div class="shimmer-line shimmer-title"></div>
        <div class="shimmer-line shimmer-header-btn"></div>
    </div>

    <div class="shimmer-table-head-row">
        <div class="shimmer-line shimmer-th sm"></div>
        <div class="shimmer-line shimmer-th img"></div>
        <div class="shimmer-line shimmer-th md"></div>
        <div class="shimmer-line shimmer-th md"></div>
        <div class="shimmer-line shimmer-th sm"></div>
        <div class="shimmer-line shimmer-th sm"></div>
        <div class="shimmer-line shimmer-th lg"></div>
    </div>

    @for ($i = 0; $i < 5; $i++)
        <div class="shimmer-table-row">
            <div class="shimmer-line shimmer-cell sm"></div>
            <div class="shimmer-line shimmer-cell shimmer-img-box"></div>
            <div class="shimmer-line shimmer-cell md"></div>
            <div class="shimmer-line shimmer-cell md"></div>
            <div class="shimmer-line shimmer-cell sm"></div>
            <div class="shimmer-line shimmer-cell badge"></div>
            <div class="shimmer-action-group">
                <div class="shimmer-line shimmer-btn"></div>
                <div class="shimmer-line shimmer-btn"></div>
            </div>
        </div>
    @endfor
</div>