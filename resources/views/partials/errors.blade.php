@if($errors->any())<ul class="text-red-400 text-sm mb-4 list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
