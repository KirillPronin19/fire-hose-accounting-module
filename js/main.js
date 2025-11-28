// Инициализация приложения
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    setupLogin();
    checkAuthStatus();
}

// Инициализация основного приложения
function initializeMainApp() {
    if (!currentUser) return;
    
    updateUserInterface();
    setupNavigation();
    setupEventListeners();
    loadDashboardData();
    renderHosesTable();
}

// Настройка навигации
function setupNavigation() {
    const navItems = document.querySelectorAll('.nav-item');
    
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const sectionId = this.getAttribute('data-section');
            
            // Проверяем доступ к разделу
            if (sectionId === 'users' && currentUser.role !== USER_ROLES.CHIEF) {
                showNotification('Доступ к этому разделу запрещен', 'error');
                return;
            }
            
            // Обновляем активный пункт меню
            navItems.forEach(nav => nav.classList.remove('active'));
            this.classList.add('active');
            
            // Показываем соответствующую секцию
            showSection(sectionId);
        });
    });
}

// Показать секцию
function showSection(sectionId) {
    const sections = document.querySelectorAll('.content-section');
    sections.forEach(section => section.classList.remove('active'));
    
    const targetSection = document.getElementById(sectionId);
    if (targetSection) {
        targetSection.classList.add('active');
        
        // Загружаем данные для секции
        switch(sectionId) {
            case 'dashboard':
                loadDashboardData();
                break;
            case 'catalog':
                renderHosesTable();
                break;
            case 'tests':
                loadTestsData();
                break;
            case 'reports':
                loadReportsData();
                break;
            case 'users':
                if (currentUser.role === USER_ROLES.CHIEF) {
                    loadUsersData();
                }
                break;
        }
    }
}

// Настройка обработчиков событий
function setupEventListeners() {
    const canEdit = currentUser.role === USER_ROLES.CHIEF || currentUser.role === USER_ROLES.GUARD;
    
    if (canEdit) {
        // Модальное окно добавления/редактирования рукава
        const modal = document.getElementById('hoseModal');
        const addBtn = document.getElementById('addHoseBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const closeBtn = document.querySelector('.close-modal');
        const form = document.getElementById('hoseForm');
        
        if (addBtn) addBtn.addEventListener('click', () => openHoseModal());
        if (cancelBtn) cancelBtn.addEventListener('click', closeHoseModal);
        if (closeBtn) closeBtn.addEventListener('click', closeHoseModal);
        if (form) form.addEventListener('submit', handleHoseSubmit);
        
        // Модальное окно изменения статуса
        const statusModal = document.getElementById('statusModal');
        const cancelStatusBtn = document.getElementById('cancelStatusBtn');
        const closeStatusBtn = document.querySelector('.close-status-modal');
        const statusForm = document.getElementById('statusForm');
        
        if (cancelStatusBtn) cancelStatusBtn.addEventListener('click', closeStatusModal);
        if (closeStatusBtn) closeStatusBtn.addEventListener('click', closeStatusModal);
        if (statusForm) statusForm.addEventListener('submit', handleStatusSubmit);
        
        // Закрытие модальных окон по клику вне их
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeHoseModal();
                }
            });
        }
        
        if (statusModal) {
            statusModal.addEventListener('click', function(e) {
                if (e.target === statusModal) {
                    closeStatusModal();
                }
            });
        }
    }

    // Фильтр по отделениям
    const departmentFilter = document.getElementById('departmentFilter');
    if (departmentFilter) {
        departmentFilter.addEventListener('change', function() {
            renderHosesTable();
        });
    }

    // Поиск
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            searchHoses(e.target.value);
        });
    }
}

// Экспортируем функции для использования в HTML
window.openStatusModal = openStatusModal;
window.completeTest = completeTest;
window.editHose = editHose;
window.deleteHose = deleteHose;
window.viewHose = viewHose;
window.generateTestReport = generateTestReport;
window.generateStatusReport = generateStatusReport;
window.generateDepartmentReport = generateDepartmentReport;