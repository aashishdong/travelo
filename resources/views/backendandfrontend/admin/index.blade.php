

<div class="min-h-screen bg-gray-100 py-6">

@foreach ($forms as $form)
  <div class="max-w-xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 mb-6">

    <!-- Header -->
    <div class="flex items-center gap-3 p-4">
      <img src="https://via.placeholder.com/40"
           class="w-10 h-10 rounded-full object-cover">
      <div>
        <p class="font-semibold text-gray-800">{{ $form->fullname }}</p>
      </div>
    </div>

    {{-- <!-- Content -->
    <div class="px-4 pb-3 text-gray-800 text-[15px] leading-relaxed">
      {{ $form->description }}
    </div> --}}

    {{-- @if(Str::endsWith($from->document, ['jpg','png','jpeg']))
      <img src="{{ asset('storage/' . $form->document) }}"
           class="w-full max-h-60 object-cover mt-2 rounded">
    @else
      <a href="{{ asset('storage/' . $form->document) }}"
         target="_blank"
         class="text-blue-600 underline mt-2 block">
        View Document
      </a>
    @endif --}}

    <!-- Action buttons -->
      <button name="action" value="approved"
              class="px-4 py-2 bg-green-600 text-white rounded"><a href="{{route('admin.approve', $form->id)}}">
                    Approve
                </a>
      </button>
      <button name="action" value="rejected"
              class="px-4 py-2 bg-red-600 text-white rounded">
              <a href="{{route('admin.decline', $form->id)}}">
        Decline
              </a>
      </button>

  </div>
@endforeach

</div>
