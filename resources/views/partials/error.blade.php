{{-- Spec 3.1: mesajul de eroare apare cu roșu, sub câmpul la care se referă. --}}
@error($field)
    <p class="field-error" id="error-{{ $field }}" role="alert">{{ $message }}</p>
@enderror
