<div class="d-flex gap-2">
    @if ($training->status)
        <a href="{{ route('trainings.show', $training) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View on site">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
        </a>
    @endif
    <a href="{{ route('admin.trainings.edit', $training) }}" class="btn btn-sm btn-outline-primary" title="Edit">
        <i class="fa-solid fa-pen"></i>
    </a>
    <form action="{{ route('admin.trainings.destroy', $training) }}" method="POST" class="js-delete-form">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
            <i class="fa-solid fa-trash"></i>
        </button>
    </form>
</div>
