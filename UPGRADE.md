# Upgrade guide

## Forms (next major)

The form component is rebuilt with steps, validation errors per field and views for all Statamic form builder fieldtypes.

- `components/form.blade.php` moved to `components/form/index.blade.php`. The tag stays `<x-rapidez-statamic::form>`; move an override of it to `resources/views/vendor/rapidez-statamic/components/form/index.blade.php`, or better: remove it and override only the part or fieldtype you need.
- Props: `formHandle` and `buttonText` are unchanged, `successText` is now `submissionText` (the old name still works), `formRedirectUrl` is new and `ajaxResponse` is removed. A custom submit button goes in the `submit` slot.
- Every `form_fields/*.blade.php` view was rewritten and gets `$field`, `$name`, `$model`, `$isRequired` and `$ariaInvalid`. Labels, instructions and errors are rendered around the field by `components/form/field.blade.php`, so overrides of the old views must drop their own label and error. `form_fields/hidden` and `form_fields/spacer` are removed.
- Invalid fields use `aria-invalid:border-red-600` instead of `border-red-500`; errors are no longer shown with a notification.
- `form-submission` now renders a `<div>` around its slot and exposes `loading`, `fieldError`, `generalError`, `step`, `isLastStep`, `nextStep` and `previousStep` next to `submit`, `success` and `error`.
- The form page builder fieldset gets `submission_text` and `redirect_url`. Republish it or add the fields to your own fieldset.
- Validation messages come from Laravel; add `lang/{locale}/validation.php` (e.g. with laravel-lang) for translated errors.
