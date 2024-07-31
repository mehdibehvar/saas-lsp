import { toggleCheckboxes, updateSelectedCount, searchTable } from './utils.js';

export function initTable() {
    const selectAllCheckbox = document.getElementById('select-all-tr-checkbox');
    const searchInput = document.getElementById('tr-search-input');
    const table = document.getElementById('task-table');

    selectAllCheckbox.addEventListener('click', () => {
        toggleCheckboxes(selectAllCheckbox, table);
    });

    searchInput.addEventListener('input', () => {
        searchTable(searchInput.value, table);
    });

    // اضافه کردن رویداد برای هر چک باکس درون جدول
    table.querySelectorAll('.tr-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', () => updateSelectedCount(table));
    });

    // به‌روزرسانی تعداد انتخاب شده‌ها در بارگذاری اولیه صفحه
    updateSelectedCount(table);
}
