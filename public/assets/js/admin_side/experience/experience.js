document.addEventListener('DOMContentLoaded', () => {
    const addExperience = document.getElementById('addExperience');
    const addPosition = document.getElementById('addPosition');
    const editor = document.getElementById('experienceEditor');
    const editorTitle = document.getElementById('experience-form-title');
    const resetButton = document.getElementById('resetExperience');
    const companyNameField = document.getElementById('companyNameField');
    const companyField = document.getElementById('nama_instansi');
    const titleField = document.getElementById('jabatan');
    const startField = document.getElementById('tgl_mulai');
    const endField = document.getElementById('tgl_akhir');
    const description = document.getElementById('deskripsi');
    const currentlyWorking = document.getElementById('currentlyWorking');
    const existingCompanyField = document.getElementById('existingCompanyField');
    const existingCompany = document.getElementById('existingCompany');
    const previousFields = document.getElementById('previousPositionFields');
    const previousPosition = document.getElementById('previousPosition');
    const previousEndField = document.getElementById('previousEndField');
    const previousEnd = document.getElementById('previousEnd');
    const createUrl = editor.action;
    let mode = existingCompany && !existingCompany.disabled ? 'position' : 'company';

    function syncEndField() {
        endField.disabled = currentlyWorking.checked;
        endField.required = !currentlyWorking.checked;
    }

    function syncPreviousEnd() {
        const closesPrevious = previousPosition.value !== '';
        previousEndField.hidden = !closesPrevious;
        previousEnd.disabled = !closesPrevious;
        previousEnd.required = closesPrevious;
        if (!closesPrevious) {
            previousEnd.value = '';
        }
    }

    function syncCompany() {
        const selected = existingCompany.selectedOptions[0];
        const openPositions = JSON.parse(selected.dataset.openPositions ?? '[]');

        previousPosition.replaceChildren(new Option('Biarkan jabatan lama tetap aktif', ''));
        for (const position of openPositions) {
            const label = [position.title || 'Jabatan', position.start].filter(Boolean).join(' · ');
            previousPosition.add(new Option(label, position.id));
        }
        previousFields.hidden = openPositions.length === 0;
        previousFields.disabled = previousFields.hidden;
        syncPreviousEnd();
    }

    function setEditorMode(nextMode) {
        mode = nextMode;
        const addingPosition = mode === 'position';
        const editing = mode === 'edit';
        const titles = { company: 'Tambah perusahaan', position: 'Tambah jabatan', edit: 'Edit jabatan' };
        editor.action = createUrl;
        editorTitle.textContent = titles[mode];
        resetButton.textContent = editing || addingPosition ? 'Batal' : 'Kosongkan';

        for (const field of [companyField, titleField, startField, endField, description]) {
            field.value = '';
        }
        companyNameField.hidden = addingPosition;
        companyField.disabled = addingPosition;
        companyField.required = mode === 'company';
        titleField.required = !editing;
        startField.required = !editing;
        currentlyWorking.checked = false;
        syncEndField();
        if (existingCompany) {
            existingCompanyField.hidden = !addingPosition;
            existingCompany.disabled = !addingPosition;
            existingCompany.required = addingPosition;
            existingCompany.value = '';
            syncCompany();
        }
    }

    addExperience.addEventListener('click', (event) => {
        event.preventDefault();
        if (mode !== 'company') {
            setEditorMode('company');
        }
        companyField.focus();
    });

    addPosition?.addEventListener('click', (event) => {
        event.preventDefault();
        if (mode !== 'position') {
            setEditorMode('position');
        }
        existingCompany.focus();
    });

    editor.addEventListener('reset', (event) => {
        event.preventDefault();
        setEditorMode('company');
    });
    currentlyWorking.addEventListener('change', syncEndField);
    syncEndField();
    existingCompany?.addEventListener('change', syncCompany);
    previousPosition?.addEventListener('change', syncPreviousEnd);

    const table = document.getElementById('tableExperience');
    if (!table) {
        return;
    }

    const search = document.getElementById('experienceSearch');
    const searchGroup = document.getElementById('experienceSearchGroup');
    const $ = window.jQuery;
    const details = document.getElementById('experienceDetails');
    const endDialog = document.getElementById('experienceEnd');
    const endForm = document.getElementById('experienceEndForm');
    const deleteDialog = document.getElementById('experienceDelete');
    const deleteForm = document.getElementById('experienceDeleteForm');

    document.getElementById('cancelExperienceEnd').addEventListener('click', () => endDialog.close());

    table.addEventListener('click', (event) => {
        const button = event.target.closest('[data-experience-action]');
        if (!button) {
            return;
        }

        const row = button.closest('tr');
        const record = JSON.parse(row.dataset.record);
        const roleLabel = [record.jabatan, record.nama_instansi].filter(Boolean).join(' · ');

        switch (button.dataset.experienceAction) {
            case 'detail': {
                const period = [record.tgl_mulai, record.open ? 'Masih bekerja' : record.tgl_akhir].filter(Boolean).join(' – ');
                details.querySelectorAll('[data-detail-field]').forEach((field) => {
                    const name = field.dataset.detailField;
                    field.textContent = (name === 'periode' ? period : record[name]) || '—';
                });
                details.showModal();
                break;
            }
            case 'edit': {
                setEditorMode('edit');
                const { open, ...fields } = record;
                for (const [name, value] of Object.entries(fields)) {
                    editor.elements.namedItem(name).value = value ?? '';
                }
                editor.action = row.dataset.updateUrl;
                currentlyWorking.checked = open;
                if (open) {
                    endField.value = '';
                }
                syncEndField();
                titleField.focus();
                break;
            }
            case 'end':
                endForm.reset();
                endForm.action = row.dataset.endUrl;
                document.getElementById('experienceEndName').textContent = roleLabel;
                endDialog.showModal();
                break;
            case 'delete':
                deleteForm.action = row.dataset.deleteUrl;
                document.getElementById('experienceDeleteName').textContent = roleLabel || 'ini';
                deleteDialog.showModal();
                break;
        }
    });

    if ($?.fn?.DataTable) {
        const experience = $(table).DataTable({
            dom: 't<"d-flex flex-wrap align-items-center justify-content-between gap-2 border-top px-3 py-2"ip>',
            lengthChange: false,
            pageLength: 10,
            autoWidth: false,
            pagingType: 'simple',
            order: [],
            columnDefs: [
                { targets: [1, 2], orderable: false },
                { targets: 3, orderable: false, searchable: false },
            ],
            language: {
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ pengalaman',
                infoEmpty: 'Tidak ada hasil',
                infoFiltered: '',
                zeroRecords: 'Tidak ada pengalaman yang cocok.',
                paginate: { previous: 'Sebelumnya', next: 'Berikutnya' },
                aria: {
                    sortAscending: ': urutkan naik',
                    sortDescending: ': urutkan turun',
                },
            },
        });
        search.addEventListener('input', () => experience.search(search.value).draw());
    } else {
        const rows = Array.from(table.tBodies[0].rows);
        const noResults = document.getElementById('experienceNoResults');
        search.addEventListener('input', () => {
            const query = search.value.trim().toLocaleLowerCase('id');
            let matches = 0;
            rows.forEach((row) => {
                row.hidden = !row.textContent.toLocaleLowerCase('id').includes(query);
                if (!row.hidden) {
                    matches += 1;
                }
            });
            noResults.hidden = matches > 0;
        });
    }

    searchGroup.hidden = false;
});
