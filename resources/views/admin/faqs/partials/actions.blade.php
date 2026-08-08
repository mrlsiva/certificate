<div class="d-flex gap-2">
    <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn btn-sm btn-outline-primary">
        <i class="fa-solid fa-pen"></i>
    </a>
    <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="js-delete-form">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger">
            <i class="fa-solid fa-trash"></i>
        </button>
    </form>
</div>
