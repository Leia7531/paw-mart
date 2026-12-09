<style>
    /* Breadcrumb block */
    .breadcrumb {
        /* No background here—let parent or layout decide */
        text-align: left !important;
        color: #555;
        background-color: transparent;
        margin-top: 5rem;
        margin-bottom: 5rem;


        /* default text color */
    }

    /* Inner container to constrain width & padding */
    .breadcrumb__inner {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* List styling */
    .breadcrumb__list {
        display: inline-flex;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    /* Each item */
    .breadcrumb__item {
        position: relative;
        font-size: 2rem;
        font-weight: 500;
        margin-right: 0.625rem;
        /* 10px */
        color: #555;
    }

    /* Separator “>” */
    .breadcrumb__item::after {
        content: "›";
        display: inline-block;
        margin-left: 0.625rem;
        color: #999;
    }

    /* Remove separator on last item */
    .breadcrumb__item--current::after {
        content: "";
    }

    /* Link styling */
    .breadcrumb__link {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .breadcrumb__link:hover {
        color: #BBAABB;
    }

    /* Current page styling */
    .breadcrumb__item--current {
        color: #BBAABB;
        font-weight: 700;
    }
</style>
<!-- filepath: resources/views/components/breadcrumb.blade.php -->
<div class="breadcrumb">
    <div class="breadcrumb__inner">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb__list">
                @foreach ($breadcrumbs as $breadcrumb)
                    @if (!$loop->last)
                        <li class="breadcrumb__item">
                            <a class="breadcrumb__link" href="{{ $breadcrumb['url'] }}">
                                {{ $breadcrumb['label'] }}
                            </a>
                        </li>
                    @else
                        <li class="breadcrumb__item breadcrumb__item--current" aria-current="page">
                            {{ $breadcrumb['label'] }}
                        </li>
                    @endif
                @endforeach
            </ol>
        </nav>
    </div>
</div>
