@props(['patients', 'selected' => null])
<label class="field"><span>Patient</span><select name="patient_id" id="patient" required>
  <option value="">Choose…</option>
  @foreach ($patients as $patient)
    <option value="{{ $patient->id }}" data-allergies="{{ $patient->allergies }}" data-conditions="{{ $patient->conditions }}" @selected((int) old('patient_id', $selected) === $patient->id)>{{ $patient->name }} ({{ $patient->code }})</option>
  @endforeach
</select></label>
