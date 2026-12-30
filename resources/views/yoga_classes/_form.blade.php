@php
    $isEditing = isset($yogaClass);
    $defaultDate = old('class_date', $isEditing ? $yogaClass->scheduled_at->format('Y-m-d') : now()->addDay()->format('Y-m-d'));
    $defaultTime = old('class_time', $isEditing ? $yogaClass->scheduled_at->format('H:i') : '07:00');
@endphp

<div class="form-grid">
    <div class="field">
        <label for="class_name" class="label">Class Name <span class="required-mark">*</span></label>
        <input
            type="text"
            id="class_name"
            name="class_name"
            class="input @error('class_name') is-invalid @enderror"
            value="{{ old('class_name', $isEditing ? $yogaClass->class_name : '') }}"
            placeholder="e.g., Morning Sunrise Flow"
            maxlength="120"
            required
        >
        @error('class_name')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="yoga_style" class="label">Yoga Style <span class="required-mark">*</span></label>
        <input
            type="text"
            id="yoga_style"
            name="yoga_style"
            list="yoga-styles"
            class="input @error('yoga_style') is-invalid @enderror"
            value="{{ old('yoga_style', $isEditing ? $yogaClass->yoga_style : '') }}"
            placeholder="Select or type style (e.g., Vinyasa, Hatha)"
            maxlength="80"
            required
        >
        <datalist id="yoga-styles">
            @foreach ($styles as $styleOption)
                <option value="{{ $styleOption }}"></option>
            @endforeach
        </datalist>
        @error('yoga_style')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="instructor" class="label">Instructor <span class="required-mark">*</span></label>
        <input
            type="text"
            id="instructor"
            name="instructor"
            class="input @error('instructor') is-invalid @enderror"
            value="{{ old('instructor', $isEditing ? $yogaClass->instructor : '') }}"
            placeholder="e.g., Ananya Sharma"
            maxlength="120"
            required
        >
        @error('instructor')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="venue" class="label">Venue <span class="required-mark">*</span></label>
        <input
            type="text"
            id="venue"
            name="venue"
            list="yoga-venues"
            class="input @error('venue') is-invalid @enderror"
            value="{{ old('venue', $isEditing ? $yogaClass->venue : '') }}"
            placeholder="e.g., Lotus Studio A"
            maxlength="150"
            required
        >
        <datalist id="yoga-venues">
            <option value="Lotus Studio A"></option>
            <option value="Serenity Hall B"></option>
            <option value="Garden Pavilion"></option>
            <option value="Rooftop Terrace"></option>
            <option value="Online - Live Stream"></option>
        </datalist>
        @error('venue')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="class_date" class="label">Class Date <span class="required-mark">*</span></label>
        <input
            type="date"
            id="class_date"
            name="class_date"
            class="input @error('class_date') is-invalid @enderror"
            value="{{ $defaultDate }}"
            @if (! $isEditing) min="{{ now()->format('Y-m-d') }}" @endif
            required
        >
        @error('class_date')
            <span class="field-error">{{ $message }}</span>
        @else
            <span class="field-hint">Must be today or a future date when scheduling.</span>
        @enderror
    </div>

    <div class="field">
        <label for="class_time" class="label">Start Time <span class="required-mark">*</span></label>
        <input
            type="time"
            id="class_time"
            name="class_time"
            class="input @error('class_time') is-invalid @enderror"
            value="{{ $defaultTime }}"
            required
        >
        @error('class_time')
            <span class="field-error">{{ $message }}</span>
        @else
            <span class="field-hint">24-hour or local studio start time.</span>
        @enderror
    </div>

    <div class="field">
        <label for="duration_minutes" class="label">Duration (Minutes) <span class="required-mark">*</span></label>
        <input
            type="number"
            id="duration_minutes"
            name="duration_minutes"
            class="input @error('duration_minutes') is-invalid @enderror"
            value="{{ old('duration_minutes', $isEditing ? $yogaClass->duration_minutes : 60) }}"
            min="15"
            max="240"
            step="5"
            required
        >
        @error('duration_minutes')
            <span class="field-error">{{ $message }}</span>
        @else
            <span class="field-hint">Allowed range: 15 to 240 minutes.</span>
        @enderror
    </div>

    <div class="field">
        <label for="capacity" class="label">Class Capacity (Seats) <span class="required-mark">*</span></label>
        <input
            type="number"
            id="capacity"
            name="capacity"
            class="input @error('capacity') is-invalid @enderror"
            value="{{ old('capacity', $isEditing ? $yogaClass->capacity : 20) }}"
            min="1"
            max="200"
            required
        >
        @error('capacity')
            <span class="field-error">{{ $message }}</span>
        @else
            <span class="field-hint">Allowed range: 1 to 200 participants.</span>
        @enderror
    </div>

    <div class="field">
        <label for="fee" class="label">Class Fee (₹) <span class="required-mark">*</span></label>
        <input
            type="number"
            id="fee"
            name="fee"
            class="input @error('fee') is-invalid @enderror"
            value="{{ old('fee', $isEditing ? number_format((float) $yogaClass->fee, 2, '.', '') : '500.00') }}"
            min="0"
            max="99999.99"
            step="0.01"
            required
        >
        @error('fee')
            <span class="field-error">{{ $message }}</span>
        @else
            <span class="field-hint">Enter 0 for free community classes.</span>
        @enderror
    </div>

    <div class="field form-full">
        <label for="description" class="label">Notes &amp; Class Focus (Optional)</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            class="textarea @error('description') is-invalid @enderror"
            placeholder="Skill level, recommended props, or breathwork focus..."
            maxlength="1000"
        >{{ old('description', $isEditing ? $yogaClass->description : '') }}</textarea>
        @error('description')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>
</div>
