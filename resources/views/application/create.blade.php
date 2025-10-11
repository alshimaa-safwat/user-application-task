@extends('layouts.app')

@section('title', 'نموذج التقديم')

@section('content')
<div class="container mt-5" style="max-width: 720px;">
    <h2 class="text-center mb-4">نموذج تقديم الطلب</h2>

    <form id="applicationForm" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">رقم الهاتف (بصيغة دولية)</label>
            <input 
                type="text" 
                name="phone" 
                class="form-control" 
                value="{{ old('phone') }}" 
                required
            >
            <small class="text-muted">يرجى إدخال الرقم مع مفتاح الدولة (مثل +20 أو +966)</small>
        </div>

        <div class="mb-3">
            <label class="form-label">تاريخ الميلاد</label>
            <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">النوع</label>
            <select name="gender" class="form-control" required>
                <option value="">اختر النوع</option>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">الدولة</label>
            <input type="text" name="country" class="form-control" value="{{ old('country') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">الملفات (صور أو PDF)</label>
            <input type="file" name="files[]" class="form-control" multiple required>
        </div>

        <div class="mb-3">
            <label class="form-label">تعليقات إضافية</label>
            <textarea name="comments" class="form-control" rows="3">{{ old('comments') }}</textarea>
        </div>

        <div id="alert-placeholder"></div>

        <div class="text-center">
            <button id="submitBtn" type="submit" class="btn btn-success px-5">إرسال الطلب</button>
        </div>
    </form>
</div>

@endsection

@section('scripts')

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('applicationForm');
    const alertBox = document.getElementById('alert-placeholder');
    const submitBtn = document.getElementById('submitBtn');

    function showAlert(type, message) {
        alertBox.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBox.innerHTML = '';
        submitBtn.disabled = true;
        const oldText = submitBtn.textContent;
        submitBtn.textContent = 'جارٍ الإرسال...';

        const formData = new FormData(form);
        console.log(formData);
        try {
            const res = await fetch("{{ route('application.store') }}", {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            const data = await res.json();

            if (res.status === 422 && data.errors) {
                // validation errors
                let html = '<ul class="mb-0">';
                for (const key in data.errors) {
                    data.errors[key].forEach(msg => html += `<li>${msg}</li>`);
                }
                html += '</ul>';
                showAlert('danger', html);
            } else if (!res.ok) {
                showAlert('danger', data.message || 'حدث خطأ أثناء إرسال الطلب.');
            } else {
                showAlert('success', data.message || 'تم إرسال الطلب بنجاح!');
                form.reset();
            }

        } catch (err) {
            showAlert('danger', 'حدث خطأ في الاتصال. حاول مرة أخرى.');
            console.error(err);
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = oldText;
        }
    });
});
</script>
@endsection
