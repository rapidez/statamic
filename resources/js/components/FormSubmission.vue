<script>
import { h } from 'vue'
import '/public/vendor/statamic/frontend/js/helpers.js'

if (window?.app?.config?.globalProperties) {
    window.app.config.globalProperties.Statamic = window.Statamic
}

const FIELD_SELECTOR = 'input:not([type="hidden"]), select, textarea'

export default {
    props: {
        callback: {
            type: Function,
        },
        redirectUrl: {
            type: String,
            default: '',
        },
    },

    data() {
        return {
            step: 0,
            lastStep: 0,
            loading: false,
            success: false,
            errors: {},
        }
    },

    computed: {
        isLastStep() {
            return this.step >= this.lastStep
        },

        generalError() {
            return Boolean(this.errors.general)
        },

        // Kept for templates written against the previous version of this component.
        error() {
            return Object.keys(this.errors).length > 0
        },
    },

    mounted() {
        this.replaceCsrfToken()
        this.refreshSteps()

        // Conditional fields can empty or fill a whole step, so the last step can change.
        this.$el.addEventListener('change', this.refreshSteps)
        this.$el.addEventListener('invalid', this.openDetails, true)
    },

    beforeUnmount() {
        this.$el.removeEventListener('change', this.refreshSteps)
        this.$el.removeEventListener('invalid', this.openDetails, true)
    },

    methods: {
        replaceCsrfToken() {
            const token = window.app?.config?.globalProperties?.csrfToken

            if (!token || token === 'STATAMIC_CSRF_TOKEN') {
                return
            }

            const field = this.$el.querySelector('input[value="STATAMIC_CSRF_TOKEN"]')

            if (field) {
                field.value = token
            }
        },

        openDetails(event) {
            let current = event.target

            while ((current = current.parentElement?.closest('details'))) {
                current.open = true
            }
        },

        steps() {
            return [...this.$el.querySelectorAll('[data-step]')]
        },

        isStepActive(index) {
            return this.steps()[index]?.querySelector(FIELD_SELECTOR) !== null
        },

        findActiveStep(from, direction) {
            for (let index = from + direction; index >= 0 && index < this.steps().length; index += direction) {
                if (this.isStepActive(index)) {
                    return index
                }
            }

            return null
        },

        refreshSteps() {
            this.$nextTick(() => {
                this.lastStep = this.findActiveStep(this.steps().length, -1) ?? 0
            })
        },

        validateStep(index) {
            const invalidField = [...(this.steps()[index]?.querySelectorAll(FIELD_SELECTOR) ?? [])].find(
                (field) => !field.disabled && !field.checkValidity(),
            )

            invalidField?.reportValidity()

            return !invalidField
        },

        nextStep() {
            if (!this.validateStep(this.step)) {
                return
            }

            const next = this.findActiveStep(this.step, 1)

            if (next !== null) {
                this.goToStep(next)
            }
        },

        previousStep() {
            const previous = this.findActiveStep(this.step, -1)

            if (previous !== null) {
                this.goToStep(previous)
            }
        },

        scrollToForm() {
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches

            this.$el.scrollIntoView({
                behavior: reduceMotion ? 'auto' : 'smooth',
                block: 'start',
            })
        },

        goToStep(index) {
            this.step = index

            this.$nextTick(() => {
                this.scrollToForm()
                this.steps()[index]?.querySelector(FIELD_SELECTOR)?.focus({ preventScroll: true })
            })
        },

        fieldError(handle) {
            const error = this.errors[handle]

            return Array.isArray(error) ? error[0] : (error ?? '')
        },

        showFirstError() {
            const handle = Object.keys(this.errors).find((key) => key !== 'general')
            const field = handle ? this.$el.querySelector(`[name="${handle}"], [name="${handle}[]"]`) : null
            const stepIndex = this.steps().findIndex((step) => step.contains(field))

            if (stepIndex !== -1) {
                this.step = stepIndex
            }

            this.$nextTick(() => {
                this.scrollToForm()
                field?.focus({ preventScroll: true })
            })
        },

        async submit(event) {
            event.preventDefault()

            const form = event.target.closest('form')

            if (this.loading || !this.validateStep(this.step)) {
                return
            }

            this.loading = true
            this.errors = {}

            try {
                const response = await rapidezFetch(form.action, {
                    method: form.method,
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        Accept: 'application/json',
                    },
                })

                const json = await response.json().catch(() => ({}))
                const errors = json.error ?? json.errors ?? {}

                if (!response.ok || Object.keys(errors).length) {
                    this.errors = Object.keys(errors).length ? errors : { general: true }
                    this.showFirstError()

                    return
                }

                if (this.callback) {
                    await this.callback()
                }

                if (this.redirectUrl) {
                    document.addEventListener(
                        'vue:loaded',
                        () => Notify(window.config.statamic.translations.form.success, 'success'),
                        { once: true },
                    )
                    Turbo.visit(window.url(this.redirectUrl))

                    return
                }

                this.success = true
                this.$nextTick(() => this.scrollToForm())
            } catch {
                this.errors = { general: true }
                this.showFirstError()
            } finally {
                this.loading = false
                // Turnstile tokens are single use, so every attempt needs a fresh one.
                window.JustBetterTurnstile?.reset(form)
            }
        },
    },

    render() {
        return h(
            'div',
            this.$slots.default?.({
                submit: this.submit,
                success: this.success,
                error: this.error,
                loading: this.loading,
                fieldError: this.fieldError,
                generalError: this.generalError,
                step: this.step,
                isLastStep: this.isLastStep,
                nextStep: this.nextStep,
                previousStep: this.previousStep,
            }),
        )
    },
}
</script>
