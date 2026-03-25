@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-slate-950/40 px-4 py-2.5 text-white border-white/15 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm placeholder:text-gray-400']) }}>
