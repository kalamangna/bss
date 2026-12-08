<script>
    document.querySelectorAll('[data-health-category-form]').forEach((form) => {
        const residentSelect = form.querySelector('[data-health-resident-selector]');
        const categorySelect = form.querySelector('[data-health-category]');
        const stuntingSelect = form.querySelector('[name="indikasi_stunting"]');
        const statusLabel = form.querySelector('[data-health-status-label]');
        const supportLabel = form.querySelector('[data-health-support-label]');
        const sections = form.querySelectorAll('[data-health-section]');

        const residentProfile = () => {
            const selectedResident = residentSelect?.selectedOptions?.[0];
            return {
                age: Number(selectedResident?.dataset.residentAge ?? residentSelect?.dataset.residentAge ?? form.dataset.residentAge),
                gender: (selectedResident?.dataset.residentGender ?? residentSelect?.dataset.residentGender ?? form.dataset.residentGender ?? '').toLowerCase(),
            };
        };

        const updateHealthFields = (clearHiddenFields = false) => {
            if (!categorySelect) return;

            const { age, gender } = residentProfile();
            const hasResidentAge = Number.isFinite(age) && age > 0;
            const category = categorySelect.value;
            const isBaby = category === 'BAYI_BALITA';
            const isPregnant = category === 'IBU_HAMIL';
            const isElderly = category === 'LANSIA';

            categorySelect.querySelectorAll('option[data-health-category-option]').forEach((option) => {
                const optionCategory = option.dataset.healthCategoryOption;
                const allowed = optionCategory === 'legacy'
                    ? option.selected
                    : optionCategory === 'BAYI_BALITA'
                        ? !hasResidentAge || age <= 5
                        : optionCategory === 'IBU_HAMIL'
                            ? (!hasResidentAge || (age > 5 && age < 60)) && gender === 'perempuan'
                            : optionCategory === 'LANSIA'
                                ? !hasResidentAge || age >= 60
                                : false;

                option.hidden = !allowed;
                option.disabled = !allowed;
            });

            const selectedOption = categorySelect.selectedOptions[0];
            if (selectedOption?.disabled) {
                categorySelect.value = '';
            }

            const selectedCategory = categorySelect.value;
            sections.forEach((section) => {
                const visible = section.dataset.healthSection === 'baby'
                    ? selectedCategory === 'BAYI_BALITA'
                    : selectedCategory === 'pregnancy'
                        ? selectedCategory === 'IBU_HAMIL'
                        : false;
                section.classList.toggle('hidden', !visible);
                section.querySelectorAll('select, input, textarea').forEach((field) => {
                    field.disabled = !visible;
                });

                if (!visible && clearHiddenFields) {
                    section.querySelectorAll('select, input, textarea').forEach((field) => {
                        field.value = '';
                    });
                }
            });

            const baby = selectedCategory === 'BAYI_BALITA';
            const elderly = selectedCategory === 'LANSIA';
            if (stuntingSelect) {
                stuntingSelect.required = baby;
                if (!baby && (clearHiddenFields || !stuntingSelect.value)) stuntingSelect.value = '0';
                if (baby && clearHiddenFields) stuntingSelect.value = '';
            }
            if (statusLabel) {
                statusLabel.textContent = baby
                    ? statusLabel.dataset.babyLabel
                    : elderly
                        ? statusLabel.dataset.elderlyLabel
                        : statusLabel.dataset.defaultLabel;
            }
            if (supportLabel) {
                supportLabel.textContent = elderly
                    ? supportLabel.dataset.elderlyLabel
                    : supportLabel.dataset.defaultLabel;
            }
        };

        categorySelect?.addEventListener('change', () => updateHealthFields(true));
        residentSelect?.addEventListener('change', () => updateHealthFields(true));
        updateHealthFields();
    });
</script>
