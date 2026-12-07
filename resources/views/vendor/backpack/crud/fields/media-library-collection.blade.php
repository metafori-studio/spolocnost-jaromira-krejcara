@include('crud::fields.inc.wrapper_start')
    <label>{{ $field['label'] ?? ucfirst($field['name']) }}</label>
    @include('crud::fields.inc.translatable_icon')

    <div class="media-collection">
        @if (isset($entry) && $entry->exists)
            @foreach ($entry->getMedia($field['name']) as $media)
                <div class="media-collection-item mb-2">
                    <input type="hidden" name="existing_media[]" value="{{ $media->id }}">
                    <img src="{{ $media->getUrl('preview') }}" alt="{{ $media->name }}" width="80" height="80" style="object-fit: cover">
                    <span>{{ $media->file_name }}</span>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="const e=this.parentElement; if(e.previousElementSibling) e.parentElement.insertBefore(e,e.previousElementSibling)">↑</button>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="const e=this.parentElement; if(e.nextElementSibling) e.parentElement.insertBefore(e.nextElementSibling,e)">↓</button>
                    <label><input type="checkbox" name="removed_media[]" value="{{ $media->id }}"> Remove</label>
                </div>
            @endforeach
        @endif
    </div>
    <input type="file" name="new_images[]" accept="image/jpeg,image/png" multiple class="form-control">
    @if (isset($field['hint'])) <p class="help-block">{!! $field['hint'] !!}</p> @endif
@include('crud::fields.inc.wrapper_end')
