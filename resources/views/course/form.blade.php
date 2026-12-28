<div class="space-y-5">
    <x-form-input label="Name" name="name" :value="old('name', $course->name ?? '')" required />
    <x-form-textarea label="Description" name="description" :value="old('description', $course->description ?? '')" rows="4" />
    <x-form-input label="Duration (weeks)" name="duration" type="number" :value="old('duration', $course->duration ?? '')" required />
    <x-form-input label="Fee" name="fee" type="number" step="0.01" :value="old('fee', $course->fee ?? '')" required />
    <x-form-select
        label="Difficulty"
        name="difficulty"
        :options="['Easy', 'Medium', 'Hard']"
        :value="old('difficulty', $course->difficulty ?? '')"
        required
    />

    <div>
        <span class="mb-1 block text-sm font-medium text-gray-700">Active</span>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="hidden" name="is_active" value="0">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}
            >
            Course is active
        </label>
        @error('is_active')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>