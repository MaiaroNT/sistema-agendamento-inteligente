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
        };

        doctorSelect.addEventListener('change', updateOptions);
        specialtySelect.addEventListener('change', updateOptions);
        updateOptions();
    });
});
