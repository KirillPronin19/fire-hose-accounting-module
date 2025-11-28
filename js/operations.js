// Просмотр рукава
function viewHose(id) {
    const hose = hoses.find(h => h.id === id);
    if (hose) {
        const statusText = getStatusText(hose.status);
        alert(`Информация о рукаве:\n\nИнвентарный номер: ${hose.inventoryNumber}\nДиаметр: ${hose.diameter} мм\nДлина: ${hose.length} м\nСтатус: ${statusText}\nПожарная часть: ${DEPARTMENTS[hose.department]}\nМестоположение: ${hose.location}\nСледующее испытание: ${formatDate(hose.nextTestDate)}\nПоследнее испытание: ${formatDate(hose.lastTestDate)}\n${hose.notes ? `Примечания: ${hose.notes}` : ''}`);
    }
}

// Отметить испытание как выполненное
function completeTest(hoseId) {
    const hose = hoses.find(h => h.id === hoseId);
    if (!hose) return;
    
    // Проверяем права
    if (hose.department !== currentUser.department) {
        showNotification('Нет прав для редактирования рукавов другой части', 'error');
        return;
    }
    
    // Устанавливаем следующую дату испытания (через 6 месяцев)
    const nextTestDate = new Date();
    nextTestDate.setMonth(nextTestDate.getMonth() + 6);
    
    // Обновляем рукав
    const index = hoses.findIndex(h => h.id === hoseId);
    if (index !== -1) {
        hoses[index].lastTestDate = new Date().toISOString().split('T')[0];
        hoses[index].nextTestDate = nextTestDate.toISOString().split('T')[0];
        hoses[index].status = 'active';
        hoses[index].notes = `Испытание выполнено ${new Date().toLocaleDateString('ru-RU')} (${currentUser.name})`;
        
        renderHosesTable();
        loadDashboardData();
        
        showNotification(`Испытание рукава ${hose.inventoryNumber} отмечено как выполненное`, 'success');
    }
}

// Создание рукава
function createHose(data) {
    const newHose = {
        id: Math.max(...hoses.map(h => h.id), 0) + 1,
        ...data,
        status: 'active',
        nextTestDate: calculateNextTestDate(),
        lastTestDate: new Date().toISOString().split('T')[0],
        notes: '',
        department: currentUser.department
    };
    
    hoses.push(newHose);
    renderHosesTable();
    loadDashboardData();
    
    showNotification('Рукав успешно добавлен', 'success');
}

// Обновление рукава
function updateHose(id, data) {
    const hose = hoses.find(h => h.id === id);
    if (!hose) return;
    
    // Проверяем права
    if (hose.department !== currentUser.department) {
        showNotification('Нет прав для редактирования рукавов другой части', 'error');
        return;
    }
    
    const index = hoses.findIndex(h => h.id === id);
    if (index !== -1) {
        hoses[index] = { ...hoses[index], ...data };
        renderHosesTable();
        loadDashboardData();
        
        showNotification('Рукав успешно обновлен', 'success');
    }
}

// Удаление рукава
function deleteHose(id) {
    const hose = hoses.find(h => h.id === id);
    if (!hose) return;
    
    // Проверяем права (только начальник части)
    if (currentUser.role !== USER_ROLES.CHIEF) {
        showNotification('Только начальник части может удалять рукава', 'error');
        return;
    }
    
    if (hose.department !== currentUser.department) {
        showNotification('Нет прав для удаления рукавов другой части', 'error');
        return;
    }
    
    if (confirm(`Вы уверены, что хотите удалить рукав ${hose.inventoryNumber}?`)) {
        hoses = hoses.filter(h => h.id !== id);
        renderHosesTable();
        loadDashboardData();
        
        showNotification('Рукав успешно удален', 'success');
    }
}

// Редактирование рукава
function editHose(id) {
    const hose = hoses.find(h => h.id === id);
    if (hose) {
        // Проверяем права
        if (hose.department !== currentUser.department) {
            showNotification('Нет прав для редактирования рукавов другой части', 'error');
            return;
        }
        openHoseModal(hose);
    }
}