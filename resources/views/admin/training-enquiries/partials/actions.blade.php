<div class="d-flex gap-2">
    <a href="mailto:{{ $enquiry->email }}" class="btn btn-sm btn-outline-secondary" title="Email">
        <i class="fa-solid fa-envelope"></i>
    </a>
    <a href="https://wa.me/{{ preg_replace('/\D/', '', $enquiry->phone) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success" title="WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    <form action="{{ route('admin.training-enquiries.destroy', $enquiry) }}" method="POST" class="js-delete-form">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
            <i class="fa-solid fa-trash"></i>
        </button>
    </form>
</div>
