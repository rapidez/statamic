# Rapidez Statamic

This package helps you integrate Statamic within your Rapidez project!

### [&rarr; Docs](https://docs.rapidez.io/3.x/packages/statamic.html)

## Branches

| Branch | Description |
| --- | --- |
| `master` | Statamic 6 |
| `7.x` | Rapidez v5 |
| `6.x` | Rapidez v4 |
| `5.x` | Rapidez v3 |
| `4.x` | Statamic 5 |
| `3.x` | Statamic 4 |

## Forms

`<x-rapidez-statamic::form form-handle="contact" />` renders a Statamic form with Vue: conditional fields, sections as steps, validation errors per field and views for all form builder fieldtypes. Props: `form-handle`, `button-text`, `submission-text` and `form-redirect-url`. Pass your own submit button with the `submit` slot, it can use the `loading` slot prop:

```blade
<x-rapidez-statamic::form form-handle="contact">
    <x-slot:submit>
        <x-rapidez::button.conversion type="submit" v-bind:disabled="loading">@lang('Send')</x-rapidez::button.conversion>
    </x-slot:submit>
</x-rapidez-statamic::form>
```

To change one fieldtype, override `resources/views/vendor/rapidez-statamic/form_fields/{type}.blade.php`; the parts of the form (steps, actions, error, success) live in `components/form/`. A Turnstile field renders when [justbetter/statamic-turnstile](https://github.com/justbetter/statamic-turnstile) is installed.

## License

GNU General Public License v3. Please see [License File](LICENSE) for more information.
