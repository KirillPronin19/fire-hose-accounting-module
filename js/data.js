// data.js - работа с реальными данными через PHP API

let hoses = [];
let currentEditingHose = null;

// DataService для работы с API
class DataService {
    async getHoses() {
        try {
            const response = await fetch('hose_inventory.php?action=get_all');
            const data = await response.json();
            
            // Преобразуем данные в формат приложения
            return data.map(hose => ({
                id: hose.id,
                inventoryNumber: hose.inventory_number,
                diameter: hose.diameter.toString(),
                length: hose.length.toString(),
                location: hose.location,
                status: this.convertStatusToApp(hose.status),
                nextTestDate: hose.next_test_date,
                lastTestDate: hose.pressure_test_date,
                notes: hose.notes || '',
                department: hose.department_id || 1
            }));
        } catch (error) {
            console.error('Ошибка получения данных:', error);
            return [];
        }
    }

    async getStats() {
        try {
            const response = await fetch('hose_inventory.php?action=get_stats');
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Ошибка получения статистики:', error);
            return { total: 0, active: 0, testing: 0, repair: 0 };
        }
    }

    convertStatusToApp(dbStatus) {
        const statusMap = {
            'service': 'active',
            'maintenance': 'test', 
            'repair': 'repair',
            'reserve': 'active',
            'active': 'active'
        };
        return statusMap[dbStatus] || 'active';
    }
}

// Создаем глобальный экземпляр
window.dataService = new DataService();

// Загрузка данных для дашборда
async function loadDashboardData() {
    try {
        console.log('Загрузка данных дашборда...');
        
        // Загружаем реальные данные
        hoses = await dataService.getHoses();
        const stats = await dataService.getStats();
        
        console.log('Получены данные:', hoses.length, 'рукавов');
        
        // Обновляем статистику
        updateElementText('totalHoses', stats.total);
        updateElementText('needTesting', stats.testing);
        updateElementText('inRepair', stats.repair);
        updateElementText('activeHoses', stats.active);
        
        // Обновляем список ближайших испытаний
        renderUpcomingTests();
        
    } catch (error) {
        console.error('Ошибка загрузки дашборда:', error);
    }
}

// Вспомогательная функция для обновления текста элемента
function updateElementText(id, value) {
    const element = document.getElementById(id);
    if (element) {
        element.textContent = value;
    }
}

// Рендер таблицы рукавов
async function renderHosesTable() {
    const tbody = document.getElementById('hosesTableBody');
    if (!tbody) {
        console.log('Таблица не найдена');
        return;
    }
    
    try {
        console.log('Рендер таблицы рукавов...');
        
        // Загружаем актуальные данные если еще не загружены
        if (hoses.length === 0) {
            hoses = await dataService.getHoses();
        }
        
        let filteredHoses = hoses;
        
        // Показываем только рукава текущей части если пользователь авторизован
        if (window.currentUser && window.currentUser.department) {
            filteredHoses = hoses.filter(hose => hose.department === currentUser.department);
        }
        
        console.log('Отфильтровано рукавов:', filteredHoses.length);
        
        if (filteredHoses.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: #5f6368;">
                        <span class="material-icons" style="font-size: 48px; margin-bottom: 16px; display: block;">inventory_2</span>
                        <p>Рукавы не найдены</p>
                    </td>
                </tr>
            `;
            return;
        }
        
        tbody.innerHTML = filteredHoses.map(hose => {
            return `
                <tr>
                    <td><strong>${escapeHtml(hose.inventoryNumber)}</strong></td>
                    <td>${escapeHtml(hose.diameter)} мм</td>
                    <td>${escapeHtml(hose.length)} м</td>
                    <td class="status-cell">
                        <div class="status-with-action">
                            <span class="status-badge status-${hose.status}">${getStatusText(hose.status)}</span>
                        </div>
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            ${formatDate(hose.nextTestDate)}
                        </div>
                    </td>
                    <td>ПЧ-${hose.department}</td>
                    <td>
                        <div style="display: flex; gap: 4px;">
                            <button class="icon-btn" onclick="viewHose(${hose.id})" title="Просмотр">
                                <span class="material-icons">visibility</span>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
        
        console.log('Таблица успешно отрендерена');
        
    } catch (error) {
        console.error('Ошибка рендера таблицы:', error);
        tbody.innerHTML = `
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px; color: #d93025;">
                    <span class="material-icons" style="font-size: 48px; margin-bottom: 16px; display: block;">error</span>
                    <p>Ошибка загрузки данных</p>
                </td>
            </tr>
        `;
    }
}

// Рендер предстоящих испытаний
function renderUpcomingTests() {
    const container = document.getElementById('upcomingTests');
    if (!container) return;
    
    const departmentHoses = window.currentUser ? 
        hoses.filter(hose => hose.department === currentUser.department) : 
        hoses;
        
    const upcoming = departmentHoses
        .filter(hose => {
            if (!hose.nextTestDate) return false;
            const testDate = new Date(hose.nextTestDate);
            const today = new Date();
            return (testDate - today) / (1000 * 60 * 60 * 24) <= 30;
        })
        .sort((a, b) => new Date(a.nextTestDate) - new Date(b.nextTestDate));
    
    if (upcoming.length === 0) {
        container.innerHTML = '<p style="color: #5f6368; text-align: center;">Нет предстоящих испытаний</p>';
        return;
    }
    
    container.innerHTML = upcoming.map(hose => {
        const daysUntilTest = Math.ceil((new Date(hose.nextTestDate) - new Date()) / (1000 * 60 * 60 * 24));
        const isUrgent = daysUntilTest <= 7;
        
        return `
            <div class="activity-item ${isUrgent ? 'urgent' : ''}">
                <span class="material-icons" style="color: ${isUrgent ? '#f9ab00' : '#5f6368'};">science</span>
                <div style="flex: 1;">
                    <strong>${escapeHtml(hose.inventoryNumber)}</strong>
                    <div style="font-size: 14px; color: #5f6368;">
                        Испытание: ${formatDate(hose.nextTestDate)}
                        ${isUrgent ? `<span style="color: #f9ab00; margin-left: 8px;">• Осталось ${daysUntilTest} дней</span>` : ''}
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// Обновление данных
async function refreshData() {
    try {
        hoses = await dataService.getHoses();
        await loadDashboardData();
        await renderHosesTable();
        console.log('Данные обновлены');
    } catch (error) {
        console.error('Ошибка обновления данных:', error);
    }
}

// Вспомогательные функции
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatDate(dateString) {
    if (!dateString) return '-';
    try {
        return new Date(dateString).toLocaleDateString('ru-RU');
    } catch {
        return dateString;
    }
}

function getStatusText(status) {
    const statusMap = {
        'active': 'Исправен',
        'test': 'На испытаниях', 
        'repair': 'В ремонте',
        'written-off': 'Списан'
    };
    return statusMap[status] || status;
}

// Инициализация данных при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM загружен, запускаем загрузку данных...');
    
    // Ждем 2 секунды и загружаем данные
    setTimeout(() => {
        console.log('Запуск загрузки данных...');
        loadDashboardData();
        renderHosesTable();
    }, 2000);
});

// Глобальные функции для вызова из HTML
window.refreshData = refreshData;
window.loadDashboardData = loadDashboardData;
window.renderHosesTable = renderHosesTable;

// Простая заглушка для функций которых может не быть
if (typeof showNotification === 'undefined') {
    window.showNotification = function(message, type) {
        console.log(`${type}: ${message}`);
    };
}

if (typeof isTestUrgent === 'undefined') {
    window.isTestUrgent = function(dateString) {
        if (!dateString) return false;
        const testDate = new Date(dateString);
        const today = new Date();
        return (testDate - today) / (1000 * 60 * 60 * 24) <= 7;
    };
}