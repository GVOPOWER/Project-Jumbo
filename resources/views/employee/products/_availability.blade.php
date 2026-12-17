{{-- Een uitgevinkt vakje stuurt zelf geen waarde mee. --}}
<div class="mb-6">
    <label class="flex items-center">
        <input type="hidden" name="available" value="0">
        <input type="checkbox" name="available" value="1" {{ old('available', $initialAvailability) ? 'checked' : '' }}
               class="w-5 h-5 text-jumbo-yellow border-gray-300 rounded focus:ring-jumbo-yellow">
        <span class="ml-2 text-gray-700 font-medium">Beschikbaar</span>
    </label>
</div>
