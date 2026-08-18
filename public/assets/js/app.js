document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('[data-auto-dismiss]');

    alerts.forEach((alert) => {
        window.setTimeout(() => {
            alert.classList.add('d-none');
        }, 4500);
    });

    document.querySelectorAll('[data-linked-medico-especialidade]').forEach((container) => {
        const doctorSelect = container.querySelector('[data-doctor-select]');
        const specialtySelect = container.querySelector('[data-specialty-select]');
        const flexibilityContainer = container.querySelector('[data-doctor-flexibility]');
        const flexibilityCheckbox = flexibilityContainer?.querySelector('input[type="checkbox"]');

        if (!doctorSelect || !specialtySelect) {
            return;
        }

        const updateOptions = () => {
            const selectedDoctor = doctorSelect.selectedOptions[0];
            const selectedSpecialty = specialtySelect.value;
            const doctorSpecialties = (selectedDoctor?.dataset.specialties || '').split(',').filter(Boolean);

            Array.from(specialtySelect.options).forEach((option) => {
                if (!option.value || !doctorSelect.value) {
                    option.disabled = false;
                    return;
                }

                option.disabled = !doctorSpecialties.includes(option.value);
            });

            Array.from(doctorSelect.options).forEach((option) => {
                const specialties = (option.dataset.specialties || '').split(',').filter(Boolean);

                if (!option.value || !selectedSpecialty) {
                    option.disabled = false;
                    return;
                }

                option.disabled = !specialties.includes(selectedSpecialty);
            });

            if (specialtySelect.selectedOptions[0]?.disabled) {
                specialtySelect.value = '';
            }

            if (doctorSelect.selectedOptions[0]?.disabled) {
                doctorSelect.value = '';
            }

            if (flexibilityContainer && flexibilityCheckbox) {
                const hasSpecificDoctor = doctorSelect.value !== '';
                flexibilityContainer.classList.toggle('d-none', !hasSpecificDoctor);
                flexibilityCheckbox.disabled = !hasSpecificDoctor;

                if (!hasSpecificDoctor) {
                    flexibilityCheckbox.checked = true;
                }
            }
        };

        doctorSelect.addEventListener('change', updateOptions);
        specialtySelect.addEventListener('change', updateOptions);
        updateOptions();
    });

    const onlyDigits = (value) => value.replace(/\D/g, '');

    const formatCpf = (value) => {
        const digits = onlyDigits(value).slice(0, 11);

        return digits
            .replace(/(\d{3})(\d)/, '$1.$2')
            .replace(/(\d{3})(\d)/, '$1.$2')
            .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    };

    const formatPhone = (value) => {
        const digits = onlyDigits(value).slice(0, 11);

        if (digits.length <= 10) {
            return digits
                .replace(/(\d{2})(\d)/, '($1) $2')
                .replace(/(\d{4})(\d)/, '$1-$2');
        }

        return digits
            .replace(/(\d{2})(\d)/, '($1) $2')
            .replace(/(\d{5})(\d)/, '$1-$2');
    };

    document.querySelectorAll('input[name="cpf"]').forEach((input) => {
        input.setAttribute('inputmode', 'numeric');
        input.setAttribute('maxlength', '14');
        input.setAttribute('pattern', '\\d{3}\\.\\d{3}\\.\\d{3}-\\d{2}');
        input.setAttribute('placeholder', input.getAttribute('placeholder') || '000.000.000-00');

        input.addEventListener('input', () => {
            input.value = formatCpf(input.value);
        });

        input.value = formatCpf(input.value);
    });

    document.querySelectorAll('input[name="telefone"]').forEach((input) => {
        input.setAttribute('inputmode', 'tel');
        input.setAttribute('maxlength', '15');
        input.setAttribute('pattern', '\\(\\d{2}\\) \\d{4,5}-\\d{4}');
        input.setAttribute('placeholder', input.getAttribute('placeholder') || '(00) 00000-0000');

        input.addEventListener('input', () => {
            input.value = formatPhone(input.value);
        });

        input.value = formatPhone(input.value);
    });

    document.querySelectorAll('input[type="email"], input[name="email"]').forEach((input) => {
        input.setAttribute('autocomplete', input.getAttribute('autocomplete') || 'email');
        input.setAttribute('placeholder', input.getAttribute('placeholder') || 'nome@email.com');

        input.addEventListener('blur', () => {
            input.value = input.value.trim().toLowerCase();
        });
    });

    document.querySelectorAll('[data-preferential-toggle]').forEach((checkbox) => {
        const form = checkbox.closest('form');
        const container = form?.querySelector('[data-preferential-reason]');
        const reasonField = container?.querySelector('textarea, input');

        if (!container || !reasonField) {
            return;
        }

        const updatePreferenceReason = () => {
            container.classList.toggle('d-none', !checkbox.checked);
            reasonField.required = checkbox.checked;

            if (!checkbox.checked) {
                reasonField.value = '';
            }
        };

        checkbox.addEventListener('change', updatePreferenceReason);
        updatePreferenceReason();
    });

    let countdownReloadScheduled = false;

    document.querySelectorAll('[data-countdown-seconds]').forEach((element) => {
        let secondsLeft = Number.parseInt(element.dataset.countdownSeconds || '0', 10);

        const renderCountdown = () => {
            if (secondsLeft <= 0) {
                element.textContent = 'Expirando';

                if (!countdownReloadScheduled) {
                    countdownReloadScheduled = true;
                    window.setTimeout(() => window.location.reload(), 2500);
                }

                return;
            }

            if (secondsLeft < 60) {
                element.textContent = 'menos de 1 min';
            } else {
                const minutes = Math.ceil(secondsLeft / 60);
                element.textContent = `${minutes} min restantes`;
            }

            secondsLeft -= 1;
        };

        renderCountdown();
        window.setInterval(renderCountdown, 1000);
    });
});
