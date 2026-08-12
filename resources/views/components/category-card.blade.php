<div class="category-box" style="--category-color: #{{ $category->color }}">
    <div class="category-box-inner">
        <div class="category-box-heading">
            <div class="category-box-icon" style="background-color: #{{ $category->color }}; color: #{{ $category->text_color }}">
                {{ $category->name[0] }}
            </div>
            <h3 class="category-box-title">
                <a href="{{ $category->url }}">{{ $category->name }}</a>
            </h3>
        </div>

        @if($category->plain_text_description)
            <p class="category-box-description">{{ $category->plain_text_description }}</p>
        @endif

        <div class="category-box-footer">
            <div class="category-box-stat">
                <span class="category-box-stat-value">{{ $category->topics_count }}</span>
                <span class="category-box-stat-label">{{ __('topics') }}</span>
            </div>
            <div class="category-box-stat">
                <span class="category-box-stat-value">{{ $category->posts_count }}</span>
                <span class="category-box-stat-label">{{ __('posts') }}</span>
            </div>
        </div>

        @if(isset($showSubcategories) && $category->children->isNotEmpty())
            <div class="category-box-subcategories">
                @foreach($category->children as $child)
                    <a href="{{ $child->url }}" class="subcategory-badge" style="--subcat-color: #{{ $child->color }}">
                        <span class="subcategory-badge-dot" style="background-color: #{{ $child->color }}"></span>
                        {{ $child->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>