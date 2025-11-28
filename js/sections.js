// Загрузка данных испытаний
function loadTestsData() {
    const container = document.getElementById('testsContainer');
    if (!container) return;
    
    const departmentHoses = hoses.filter(hose => hose.department === currentUser.department);
    const canEdit = currentUser.role === USER_ROLES.CHIEF || currentUser.role === USER_ROLES.GUARD;
    
    container.innerHTML = `
        <div style="background: white; border-radius: 8px; padding: 24px;">
            <h3 style="margin-bottom: 16px;">График испытаний - ${DEPARTMENTS[currentUser.department]}</h3>
            <div style="display: grid; gap: 16px;">
                ${departmentHoses.filter(h => h.status === 'test').map(hose => `
                    <div style="display: flex; justify-content: between; align-items: center; padding: 16px; border: 1px solid #dadce0; border-radius: 8px;">
                        <div style="flex: 1;">
                            <strong>${hose.inventoryNumber}</strong>
                            <div style="color: #5f6368; font-size: 14px;">
                                ${hose.diameter} мм • ${hose.length} м • ${hose.location}
                            </div>
                            ${hose.notes ? `<div style="color: #5f6368; font-size: 14px; margin-top: 4px;">${hose.notes}</div>` : ''}
                        </div>
                        ${canEdit ? `
                            <button class="btn-primary" onclick="completeTest(${hose.id})">
                                <span class="material-icons">check</span>
                                Завершить испытание
                            </button>
                        ` : ''}
                    </div>
                `).join('')}
                ${departmentHoses.filter(h => h.status === 'test').length === 0 ? 
                    '<p style="text-align: center; color: #5f6368; padding: 40px;">Нет рукавов на испытаниях</p>' : ''}
            </div>
        </div>
    `;
}

// Загрузка данных отчётов
function loadReportsData() {
    const container = document.getElementById('reportsContainer');
    if (!container) return;
    
    const departmentHoses = hoses.filter(hose => hose.department === currentUser.department);
    
    container.innerHTML = `
        <div style="background: white; border-radius: 8px; padding: 24px;">
            <h3 style="margin-bottom: 16px;">Отчёты - ${DEPARTMENTS[currentUser.department]}</h3>
            <div style="display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
                <div class="report-card" onclick="generateTestReport()">
                    <span class="material-icons">science</span>
                    <h4>Отчёт по испытаниям</h4>
                    <p>Статистика выполненных и предстоящих испытаний</p>
                </div>
                <div class="report-card" onclick="generateStatusReport()">
                    <span class="material-icons">assessment</span>
                    <h4>Отчёт по статусам</h4>
                    <p>Обзор состояния рукавов по статусам</p>
                </div>
                <div class="report-card" onclick="generateDepartmentReport()">
                    <span class="material-icons">summarize</span>
                    <h4>Сводный отчёт</h4>
                    <p>Полная информация по всем рукавам части</p>
                </div>
            </div>
        </div>
    `;
}

// Загрузка данных пользователей
function loadUsersData() {
    const container = document.getElementById('usersContainer');
    if (!container) return;
    
    const departmentUsers = USERS.filter(user => user.department === currentUser.department);
    
    container.innerHTML = `
        <div style="background: white; border-radius: 8px; padding: 24px;">
            <h3 style="margin-bottom: 16px;">Пользователи - ${DEPARTMENTS[currentUser.department]}</h3>
            <div style="display: grid; gap: 12px;">
                ${departmentUsers.map(user => `
                    <div style="display: flex; justify-content: between; align-items: center; padding: 16px; border: 1px solid #dadce0; border-radius: 8px;">
                        <div style="flex: 1;">
                            <strong>${user.name}</strong>
                            <div style="color: #5f6368; font-size: 14px;">
                                Логин: ${user.username} • Роль: ${getRoleText(user.role)}
                            </div>
                        </div>
                        <span class="status-badge ${user.role === USER_ROLES.CHIEF ? 'status-active' : user.role === USER_ROLES.GUARD ? 'status-repair' : 'status-test'}">
                            ${getRoleText(user.role)}
                        </span>
                    </div>
                `).join('')}
            </div>
            <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #dadce0;">
                <h4 style="margin-bottom: 16px;">Описание ролей:</h4>
                <div style="display: grid; gap: 12px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span class="status-badge status-active">Начальник части</span>
                        <span style="color: #5f6368; font-size: 14px;">- полный доступ к управлению рукавами и пользователями своей части</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span class="status-badge status-repair">Начальник караула</span>
                        <span style="color: #5f6368; font-size: 14px;">- доступ к редактированию рукавов своей части</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span class="status-badge status-test">Просмотр</span>
                        <span style="color: #5f6368; font-size: 14px;">- только просмотр информации о рукавах своей части</span>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Генерация отчётов
function generateTestReport() {
    const departmentHoses = hoses.filter(hose => hose.department === currentUser.department);
    
    const testedThisMonth = departmentHoses.filter(hose => {
        const lastTest = new Date(hose.lastTestDate);
        const now = new Date();
        return lastTest.getMonth() === now.getMonth() && lastTest.getFullYear() === now.getFullYear();
    }).length;
    
    const needTesting = departmentHoses.filter(hose => {
        const testDate = new Date(hose.nextTestDate);
        const today = new Date();
        return (testDate - today) / (1000 * 60 * 60 * 24) <= 30;
    }).length;
    
    const activeHoses = departmentHoses.filter(hose => hose.status === 'active').length;
    
    alert(`Отчёт по испытаниям - ${DEPARTMENTS[currentUser.department]}\n\n• Всего рукавов: ${departmentHoses.length}\n• Испытано в этом месяце: ${testedThisMonth}\n• Требуют испытаний: ${needTesting}\n• Исправны: ${activeHoses}\n• В ремонте: ${departmentHoses.filter(h => h.status === 'repair').length}\n• Списанных: ${departmentHoses.filter(h => h.status === 'written-off').length}`);
}

function generateStatusReport() {
    const departmentHoses = hoses.filter(hose => hose.department === currentUser.department);
    
    const statusCounts = {};
    departmentHoses.forEach(hose => {
        statusCounts[hose.status] = (statusCounts[hose.status] || 0) + 1;
    });
    
    let report = `Отчёт по статусам - ${DEPARTMENTS[currentUser.department]}\n\n`;
    Object.keys(statusCounts).forEach(status => {
        report += `• ${getStatusText(status)}: ${statusCounts[status]} рукавов\n`;
    });
    
    alert(report);
}

function generateDepartmentReport() {
    const departmentHoses = hoses.filter(hose => hose.department === currentUser.department);
    
    let report = `Сводный отчёт - ${DEPARTMENTS[currentUser.department]}\n\n`;
    report += `Общее количество рукавов: ${departmentHoses.length}\n\n`;
    
    departmentHoses.forEach(hose => {
        report += `${hose.inventoryNumber} - ${hose.diameter}мм/${hose.length}м - ${getStatusText(hose.status)} - ${formatDate(hose.nextTestDate)}\n`;
    });
    
    alert(report);
}