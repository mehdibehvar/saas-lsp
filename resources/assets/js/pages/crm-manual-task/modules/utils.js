document.addEventListener('DOMContentLoaded', () => {
    const selectAllCheckbox = document.getElementById('select-all-tr-checkbox');
    const table = document.querySelector('table.striped.primary');
    const showTasksByPeriodButton = document.getElementById('show-tasks-by-period');
    const tasksByPeriodResult = document.getElementById('tasks-by-period-result');

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('click', () => {
            toggleCheckboxes(selectAllCheckbox, table);
            showTasksByPeriod(table);
            checkSelectedRows(table);
        });
    }

    const checkboxes = table.querySelectorAll('.tr-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', () => {
            updateSelectedCount(table);
            updateSelectAllCheckbox(table);
            showTasksByPeriod(table);
            checkSelectedRows(table);
        });
    });

    if (showTasksByPeriodButton) {
        showTasksByPeriodButton.addEventListener('click', () => {
            showTasksByPeriod(table);
            if (tasksByPeriodResult.classList.contains('d-none')) {
                tasksByPeriodResult.classList.remove('d-none');
            } else {
                tasksByPeriodResult.classList.add('d-none');
            }
        });
    }

    // به‌روزرسانی تعداد سطرها در بارگذاری اولیه صفحه
    updateRowCount(table);
    checkSelectedRows(table);
    updateTotalSelectedCount(table); // به‌روزرسانی تعداد کل چک‌باکس‌های انتخاب‌شده در بارگذاری اولیه صفحه
});

export function toggleCheckboxes(source, table) {
    const rows = table.querySelectorAll('tbody tr:not(.no-results)');
    rows.forEach(row => {
        if (row.style.display !== 'none') {
            const checkbox = row.querySelector('.tr-checkbox');
            if (checkbox) {
                checkbox.checked = source.checked;
            }
        }
    });
    updateSelectedCount(table);
    updateSelectAllCheckbox(table);
    updateTotalSelectedCount(table); // به‌روزرسانی تعداد کل چک‌باکس‌های انتخاب‌شده
}

export function updateSelectedCount(table) {
    const checkboxes = table.querySelectorAll('.tr-checkbox');
    const selectedCount = Array.from(checkboxes).filter(checkbox => checkbox.checked && checkbox.closest('tr').style.display !== 'none').length;
    const checkboxCount = document.getElementById('tr-checkbox-count');
    checkboxCount.innerText = `${selectedCount} تسک انتخاب شده`;
}

export function updateTotalSelectedCount(table) {
    const checkboxes = table.querySelectorAll('.tr-checkbox');
    const totalSelectedCount = Array.from(checkboxes).filter(checkbox => checkbox.checked).length;
    const checkboxCount = document.getElementById('tr-checkbox-count');
    checkboxCount.innerText = `${totalSelectedCount} تسک انتخاب شده`;
}

export function updateSelectAllCheckbox(table) {
    const rows = table.querySelectorAll('tbody tr:not(.no-results)');
    const selectAllCheckbox = document.getElementById('select-all-tr-checkbox');
    const visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
    const allChecked = visibleRows.length > 0 && visibleRows.every(row => {
        const checkbox = row.querySelector('.tr-checkbox');
        return checkbox && checkbox.checked;
    });
    selectAllCheckbox.checked = allChecked;
    selectAllCheckbox.disabled = visibleRows.length === 0;
}

export function searchTable(query, table) {
    const rows = table.querySelectorAll('tbody tr:not(.no-results)');
    let noResultRow = table.querySelector('.no-results');

    // اگر سطر no-results وجود ندارد، آن را ایجاد و به انتهای جدول اضافه کنید
    if (!noResultRow) {
        noResultRow = document.createElement('tr');
        noResultRow.classList.add('no-results');
        noResultRow.style.display = 'none';
        noResultRow.innerHTML = `<td colspan="7">نتیجه‌ای برای جستجو یافت نشد</td>`;
        table.querySelector('tbody').appendChild(noResultRow);
    }

    let matchFound = false;
    const checkboxStates = {};

    // ذخیره وضعیت چک‌باکس‌ها
    rows.forEach(row => {
        const checkbox = row.querySelector('.tr-checkbox');
        if (checkbox) {
            checkboxStates[row.dataset.id] = checkbox.checked;
        }
    });

    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        let match = false;
        cells.forEach(cell => {
            const markElements = cell.querySelectorAll('.mark');
            markElements.forEach(markElement => {
                const originalText = markElement.textContent;
                const searchText = query.toLowerCase();
                const cellText = originalText.toLowerCase();
                if (cellText.includes(searchText)) {
                    match = true;
                    markElement.innerHTML = highlightText(originalText, searchText);
                } else {
                    markElement.innerHTML = originalText; // حذف هایلایت قبلی
                }
            });
        });
        if (match) {
            row.style.display = '';
            matchFound = true;
        } else {
            row.style.display = 'none';
        }
    });

    // بازیابی وضعیت چک‌باکس‌ها
    rows.forEach(row => {
        const checkbox = row.querySelector('.tr-checkbox');
        if (checkbox && checkboxStates[row.dataset.id] !== undefined) {
            checkbox.checked = checkboxStates[row.dataset.id];
        }
    });

    const selectAllCheckbox = document.getElementById('select-all-tr-checkbox');
    if (!matchFound) {
        noResultRow.style.display = '';
        noResultRow.innerHTML = `<td colspan="7">نتیجه‌ای برای "${query}" یافت نشد</td>`;
        // Uncheck and disable the select-all checkbox if no results are found
        if (selectAllCheckbox) {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.disabled = true;
        }
    } else {
        noResultRow.style.display = 'none';
        if (selectAllCheckbox) {
            selectAllCheckbox.disabled = false;
        }
    }

    updateSelectedCount(table); // به‌روزرسانی تعداد انتخاب‌ها بعد از بازیابی وضعیت چک‌باکس‌ها
    updateSelectAllCheckbox(table);
    updateRowCount(table); // به‌روزرسانی تعداد سطرها پس از جستجو
    checkSelectedRows(table);
    updateTotalSelectedCount(table); // به‌روزرسانی تعداد کل چک‌باکس‌های انتخاب‌شده
}

function highlightText(text, query) {
    const regex = new RegExp(`(${query})`, 'gi');
    return text.replace(regex, '<mark>$1</mark>');
}

function showTasksByPeriod(table) {
    const rows = table.querySelectorAll('tbody tr');
    const periodCounts = {};

    rows.forEach(row => {
        const checkbox = row.querySelector('.tr-checkbox');
        if (checkbox && checkbox.checked) {
            const sortCell = row.querySelector('.sort');
            const periodElement = sortCell ? sortCell.querySelector('.t-subtitle') : null;
            const period = periodElement ? periodElement.textContent.trim() : 'نامشخص';
            if (periodCounts[period]) {
                periodCounts[period]++;
            } else {
                periodCounts[period] = 1;
            }
        }
    });

    const resultTable = document.getElementById('tasks-by-period-result');
    if (!resultTable) {
        console.error('جدول tasks-by-period-result یافت نشد.');
        return;
    }

    // پاک کردن thead و tbody قبلی
    resultTable.innerHTML = '';

    if (Object.keys(periodCounts).length > 0) {
        // ایجاد thead
        const thead = document.createElement('thead');
        const theadRow = document.createElement('tr');
        theadRow.innerHTML = `
            <th>دوره</th>
            <th class="text-center">تعداد</th>
        `;
        thead.appendChild(theadRow);
        resultTable.appendChild(thead);

        // ایجاد tbody
        const tbody = document.createElement('tbody');
        for (const period in periodCounts) {
            const count = periodCounts[period];
            const resultRow = document.createElement('tr');
            resultRow.innerHTML = `
                <td><small class="t-subtitle">${period}</td>
                <td class="text-center"><small class="badge-primary xs bg-primary-50 rounded">${count}</td>
            `;
            tbody.appendChild(resultRow);
        }
        resultTable.appendChild(tbody);
    } else {
        // اگر هیچ داده‌ای وجود ندارد، جدول را مخفی کنید
        resultTable.classList.add('d-none');
    }
}

function updateRowCount(table) {
    const rows = table.querySelectorAll('tbody tr:not(.no-results)');
    const visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
    const rowCountElement = document.getElementById('tr-count');
    rowCountElement.innerText = visibleRows.length;
}

function checkSelectedRows(table) {
    const checkboxes = table.querySelectorAll('.tr-checkbox');
    const formTaskDisable = document.getElementById('form-task-disable');
    const isAnyRowSelected = Array.from(checkboxes).some(checkbox => checkbox.checked);

    if (isAnyRowSelected) {
        formTaskDisable.style.display = 'none';
    } else {
        formTaskDisable.style.display = 'flex';
    }
}
