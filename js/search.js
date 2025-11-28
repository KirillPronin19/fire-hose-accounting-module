// Поиск рукавов
function searchHoses(searchTerm) {
    if (!searchTerm) {
        renderHosesTable();
        return;
    }
    
    const departmentFilter = document.getElementById('departmentFilter');
    const showAll = departmentFilter ? departmentFilter.value === 'all' : false;
    
    let filteredHoses = hoses;
    
    if (!showAll) {
        filteredHoses = hoses.filter(hose => hose.department === currentUser.department);
    }
    
    filteredHoses = filteredHoses.filter(hose => 
        hose.inventoryNumber.toLowerCase().includes(searchTerm.toLowerCase()) ||
        hose.diameter.includes(searchTerm) ||
        hose.location.toLowerCase().includes(searchTerm.toLowerCase()) ||
        getStatusText(hose.status).toLowerCase().includes(searchTerm.toLowerCase()) ||
        DEPARTMENTS[hose.department].toLowerCase().includes(searchTerm.toLowerCase())
    );
    
    const tbody = document.getElementById('hosesTableBody');
    if (!tbody) return;
    
    if (filteredHoses.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px; color: #5f6368;">
                    <span class="material-icons" style="font-size: 48px; margin-bottom: 16px; display: block;">search</span>
                    <p>По запросу "${searchTerm}" ничего не найдено</p>
                </td>
            </tr>
        `;
        return;
    }
    
    const canEdit = currentUser.role === USER_ROLES.CHIEF || currentUser.role === USER_ROLES.GUARD;
    
    tbody.innerHTML = filteredHoses.map(hose => {
        const canEditThisHose = canEdit && hose.department === currentUser.department;
        
        return `
            <tr>
                <td><strong>${hose.inventoryNumber}</strong></td>
                <td>${hose.diameter} мм</td>
                <td>${hose.length} м</td>
                <td class="status-cell">
                    <div class="status-with-action">
                        <span class="status-badge status-${hose.status}">${getStatusText(hose.status)}</span>
                        ${canEditThisHose ? `
                            <button class="quick-action" onclick="openStatusModal(${hose.id})" title="Изменить статус">
                                <span class="material-icons" style="font-size: 16px;">edit</span>
                            </button>
                        ` : ''}
                    </div>
                </td>
                <td>${formatDate(hose.nextTestDate)}</td>
                <td>
                    ${DEPARTMENTS[hose.department]}
                    ${hose.department !== currentUser.department ? '<span class="permission-badge">только просмотр</span>' : ''}
                </td>
                <td>
                    <div style="display: flex; gap: 4px;">
                        <button class="icon-btn" onclick="viewHose(${hose.id})" title="Просмотр">
                            <span class="material-icons">visibility</span>
                        </button>
                        ${canEditThisHose ? `
                            <button class="icon-btn" onclick="editHose(${hose.id})" title="Редактировать">
                                <span class="material-icons">edit</span>
                            </button>
                            <button class="icon-btn" onclick="completeTest(${hose.id})" title="Отметить испытание">
                                <span class="material-icons">check_circle</span>
                            </button>
                            ${currentUser.role === USER_ROLES.CHIEF ? `
                                <button class="icon-btn" onclick="deleteHose(${hose.id})" title="Удалить">
                                    <span class="material-icons">delete</span>
                                </button>
                            ` : ''}
                        ` : ''}
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}