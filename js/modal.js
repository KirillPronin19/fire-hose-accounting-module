// Открытие модального окна для добавления/редактирования рукава
function openHoseModal(hose = null) {
    const modal = document.getElementById('hoseModal');
    const title = document.getElementById('modalTitle');
    const form = document.getElementById('hoseForm');
    
    if (!modal || !title || !form) return;
    
    if (hose) {
        title.textContent = 'Редактирование рукава';
        form.dataset.editId = hose.id;
        
        document.getElementById('inventoryNumber').value = hose.inventoryNumber;
        document.getElementById('diameter').value = hose.diameter;
        document.getElementById('length').value = hose.length;
        document.getElementById('location').value = hose.location;
    } else {
        title.textContent = 'Добавление рукава';
        delete form.dataset.editId;
        form.reset();
    }
    
    modal.classList.add('active');
}

// Закрытие модального окна добавления/редактирования
function closeHoseModal() {
    const modal = document.getElementById('hoseModal');
    if (modal) {
        modal.classList.remove('active');
    }
    const form = document.getElementById('hoseForm');
    if (form) {
        form.reset();
    }
}

// Открытие модального окна изменения статуса
function openStatusModal(hoseId) {
    const hose = hoses.find(h => h.id === hoseId);
    if (!hose) return;
    
    // Проверяем права на редактирование этого рукава
    if (hose.department !== currentUser.department) {
        showNotification('Нет прав для редактирования рукавов другой части', 'error');
        return;
    }
    
    currentEditingHose = hose;
    
    const modal = document.getElementById('statusModal');
    const form = document.getElementById('statusForm');
    
    if (!modal || !form) return;
    
    // Заполняем форму текущими значениями
    const statusSelect = document.getElementById('statusSelect');
    const nextTestDate = document.getElementById('nextTestDate');
    const statusNotes = document.getElementById('statusNotes');
    
    if (statusSelect) statusSelect.value = hose.status;
    if (nextTestDate) nextTestDate.value = hose.nextTestDate;
    if (statusNotes) statusNotes.value = hose.notes || '';
    
    modal.classList.add('active');
}

// Закрытие модального окна статуса
function closeStatusModal() {
    const modal = document.getElementById('statusModal');
    if (modal) {
        modal.classList.remove('active');
    }
    currentEditingHose = null;
    const form = document.getElementById('statusForm');
    if (form) {
        form.reset();
    }
}

// Обработка формы добавления/редактирования рукава
function handleHoseSubmit(e) {
    e.preventDefault();
    
    const formData = {
        inventoryNumber: document.getElementById('inventoryNumber').value,
        diameter: document.getElementById('diameter').value,
        length: document.getElementById('length').value,
        location: document.getElementById('location').value
    };
    
    const editId = e.target.dataset.editId;
    
    if (editId) {
        // Редактирование существующего рукава
        updateHose(parseInt(editId), formData);
    } else {
        // Добавление нового рукава
        createHose(formData);
    }
    
    closeHoseModal();
}

// Обработка формы изменения статуса
function handleStatusSubmit(e) {
    e.preventDefault();
    
    if (!currentEditingHose) return;
    
    const formData = {
        status: document.getElementById('statusSelect').value,
        nextTestDate: document.getElementById('nextTestDate').value,
        notes: document.getElementById('statusNotes').value
    };
    
    // Обновляем рукав
    const index = hoses.findIndex(h => h.id === currentEditingHose.id);
    if (index !== -1) {
        hoses[index] = { ...hoses[index], ...formData };
        
        // Если статус меняется на "test", обновляем дату последнего испытания
        if (formData.status === 'test') {
            hoses[index].lastTestDate = new Date().toISOString().split('T')[0];
        }
        
        renderHosesTable();
        loadDashboardData();
        
        showNotification('Статус рукава успешно обновлен', 'success');
    }
    
    closeStatusModal();
}