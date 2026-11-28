document.addEventListener('DOMContentLoaded', () => {
    const addExperience = document.getElementById('addExperience');
    const editor = document.getElementById('experienceEditor');
    const editorTitle = document.getElementById('experience-form-title');
    const resetButton = document.getElementById('resetExperience');
    const firstField = document.getElementById('nama_instansi');
    const createUrl = editor.action;

    addExperience.addEventListener('click', (event) => {
        event.preventDefault();
        if (editor.action !== createUrl) {
            editor.reset();
        }
        firstField.focus();
    });

    editor.addEventListener('reset', () => {
        editor.action = createUrl;
        editorTitle.textContent = 'Tambah pengalaman';
        resetButton.textContent = 'Kosongkan';
    });

    const table = document.getElementById('tableExperience');
    if (!table) {
        return;
    }

    const search = document.getElementById('experienceSearch');
    const searchGroup = document.getElementById('experienceSearchGroup');
    const $ = window.jQuery;
    const details = document.getElementById('experienceDetails');
    const deleteDialog = document.getElementById('experienceDelete');
    const deleteForm = document.getElementById('experienceDeleteForm');

    table.addEventListener('click', (event) => {
        const button = event.target.closest('[data-experience-action]');
        if (!button) {
            return;
        }

        const row = button.closest('tr');
        const record = JSON.parse(row.dataset.record);

        switch (button.dataset.experienceAction) {
            case 'detail': {
                const period = [record.tgl_mulai, record.tgl_akhir].filter(Boolean).join(' – ');
                details.querySelectorAll('[data-detail-field]').forEach((field) => {
                    const name = field.dataset.detailField;
                    field.textContent = (name === 'periode' ? period : record[name]) || '—';
                });
                details.showModal();
                break;
            }
            case 'edit':
                for (const [name, value] of Object.entries(record)) {
                    editor.elements.namedItem(name).value = value ?? '';
                }
                editor.action = row.dataset.updateUrl;
                editorTitle.textContent = 'Edit pengalaman';
                resetButton.textContent = 'Batal edit';
                firstField.focus();
                break;
            case 'delete':
                deleteForm.action = row.dataset.deleteUrl;
                document.getElementById('experienceDeleteName').textContent = record.nama_instansi || record.jabatan || 'ini';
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
