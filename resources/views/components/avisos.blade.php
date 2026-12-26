@if (session('success'))<p role="status" class="mb-6 bg-coentro p-4 font-semibold text-white">{{ session('success') }}</p>@endif
@if (session('warning'))<p role="alert" class="mb-6 bg-milho p-4 font-semibold">{{ session('warning') }}</p>@endif
@if ($errors->any() || $errors->profile->any() || $errors->password->any())<p role="alert" class="mb-6 bg-beterraba p-4 font-semibold text-white">{{ $errors->has('note') ? $errors->first('note') : 'Confira os campos marcados abaixo.' }}</p>@endif
