@use('TypiCMS\Modules\Core\Support\ModuleUrl')
<x-core::layouts.public
    :title="$model->title.' – '.__('Projects').' – '.websiteTitle()"
    :og-title="$model->title ?? ''"
    :description="$model->summary ?? ''"
    :og-image="$model->ogImageUrl()"
    :body-class="'body-projects body-project-'.$model->id.' body-page body-page-'.$page->id"
    :page="$page"
    :model="$model"
>
    <article class="project">
        <header class="project-header">
            <div class="project-header-container">
                <div class="project-header-navigator">
                    <div class="items-navigator">
                        <a
                            class="btn btn-sm btn-solid theme-secondary items-navigator-back"
                            href="{{ ModuleUrl::item('projects', $model->category->slug) }}"
                        >← {{ $model->category->title }}</a>
                        <div class="btn-group btn-group-sm items-navigator-previous-next">
                            <a
                                class="btn btn-solid theme-secondary items-navigator-previous @if (! ($prev = $model->prev($model->category_id))) disabled @endif"
                                href="@if ($prev) {{ $prev->url() }} @endif"
                            >
                                ←
                                @lang('Previous')
                            </a>
                            <a
                                class="btn btn-solid theme-secondary items-navigator-next @if (! ($next = $model->next($model->category_id))) disabled @endif"
                                href="@if ($next) {{ $next->url() }} @endif"
                            >
                                @lang('Next')
                                →
                            </a>
                        </div>
                    </div>
                </div>
                <h1 class="project-title">{{ $model->title }}</h1>
                <div class="project-date"><x-core::date-localized :date="$model->date" /></div>
            </div>
        </header>
        <div class="project-body">
            @if ($model->summary)
                <p class="project-summary">{!! nl2br(e($model->summary)) !!}</p>
            @endif

            @if ($model->image)
                <figure class="project-picture">
                    <img
                        class="project-picture-image"
                        src="{{ $model->image->render(2000, 1000) }}"
                        width="{{ $model->image->width }}"
                        height="{{ $model->image->height }}"
                        alt=""
                    />
                    @if ($model->image->description)
                        <figcaption class="project-picture-legend">{{ $model->image->description }}</figcaption>
                    @endif
                </figure>
            @endif

            @if ($model->body)
                <div class="rich-content">{!! $model->formattedBody() !!}</div>
            @endif

            @include('public.files._document-list')
            @include('public.files._image-list')
        </div>
    </article>
</x-core::layouts.public>
