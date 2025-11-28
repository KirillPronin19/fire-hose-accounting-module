// Система пользователей и ролей
const USER_ROLES = {
    CHIEF: 'chief',        // Начальник части - полный доступ к своей части
    GUARD: 'guard',        // Начальник караула - доступ к редактированию своей части
    VIEWER: 'viewer'       // Просмотр - только чтение своей части
};

// Тестовые пользователи
const USERS = [
    { id: 1, username: 'chief1', password: 'pass123', role: USER_ROLES.CHIEF, department: 1, name: 'Иванов А.С.' },
    { id: 2, username: 'guard1', password: 'pass123', role: USER_ROLES.GUARD, department: 1, name: 'Петров В.И.' },
    { id: 3, username: 'viewer1', password: 'pass123', role: USER_ROLES.VIEWER, department: 1, name: 'Сидоров К.Д.' },
    { id: 4, username: 'chief2', password: 'pass123', role: USER_ROLES.CHIEF, department: 2, name: 'Смирнов П.К.' },
    { id: 5, username: 'guard2', password: 'pass123', role: USER_ROLES.GUARD, department: 2, name: 'Козлов М.В.' }
];

// Пожарные части
const DEPARTMENTS = {
    1: 'ПЧ-1 (Центральная)',
    2: 'ПЧ-2 (Северная)', 
    3: 'ПЧ-3 (Южная)',
    4: 'ПЧ-4 (Западная)'
};

// Текущий пользователь и состояние приложения
let currentUser = null;
let currentDepartment = null;

// Настройка системы авторизации
function setupLogin() {
    const loginForm = document.getElementById('loginForm');
    const loginScreen = document.getElementById('loginScreen');
    const app = document.getElementById('app');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const department = parseInt(document.getElementById('department').value);
            
            const user = authenticateUser(username, password, department);
            
            if (user) {
                currentUser = user;
                currentDepartment = department;
                
                // Сохраняем в localStorage
                localStorage.setItem('currentUser', JSON.stringify(user));
                localStorage.setItem('currentDepartment', department.toString());
                
                // Переключаем на основное приложение
                loginScreen.classList.remove('active');
                app.style.display = 'flex';
                
                // Инициализируем основное приложение
                initializeMainApp();
                
                showNotification(`Добро пожаловать, ${user.name}!`, 'success');
            } else {
                showNotification('Неверные учетные данные или доступ к части запрещен', 'error');
            }
        });
    }
    
    // Кнопка выхода
    const logoutBtn = document.querySelector('.logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function() {
            logout();
        });
    }
}

// Проверка статуса авторизации
function checkAuthStatus() {
    const savedUser = localStorage.getItem('currentUser');
    const savedDepartment = localStorage.getItem('currentDepartment');
    
    if (savedUser && savedDepartment) {
        currentUser = JSON.parse(savedUser);
        currentDepartment = parseInt(savedDepartment);
        
        document.getElementById('loginScreen').classList.remove('active');
        document.getElementById('app').style.display = 'flex';
        initializeMainApp();
    }
}

// Выход из системы
function logout() {
    currentUser = null;
    currentDepartment = null;
    localStorage.removeItem('currentUser');
    localStorage.removeItem('currentDepartment');
    
    document.getElementById('app').style.display = 'none';
    document.getElementById('loginScreen').classList.add('active');
    
    // Очищаем форму
    document.getElementById('loginForm').reset();
}

// Аутентификация пользователя
function authenticateUser(username, password, department) {
    return USERS.find(user => 
        user.username === username && 
        user.password === password && 
        user.department === department
    );
}

// Обновление интерфейса в зависимости от роли
function updateUserInterface() {
    // Обновляем информацию о пользователе
    document.getElementById('userName').textContent = currentUser.name;
    document.getElementById('userRole').textContent = getRoleText(currentUser.role);
    document.getElementById('userDepartment').textContent = DEPARTMENTS[currentUser.department];
    
    document.getElementById('currentUserInfo').textContent = `${currentUser.name} (${getRoleText(currentUser.role)})`;
    document.getElementById('currentDepartmentInfo').textContent = DEPARTMENTS[currentUser.department];
    
    document.getElementById('departmentTitle').textContent = `Статистика по ${DEPARTMENTS[currentUser.department]}`;
    
    // Управление видимостью элементов в зависимости от роли
    const canEdit = currentUser.role === USER_ROLES.CHIEF || currentUser.role === USER_ROLES.GUARD;
    const isChief = currentUser.role === USER_ROLES.CHIEF;
    
    // Кнопки добавления/редактирования
    const addHoseBtn = document.getElementById('addHoseBtn');
    if (addHoseBtn) {
        addHoseBtn.style.display = canEdit ? 'flex' : 'none';
    }
    
    // Раздел пользователей (только для начальников)
    const usersSection = document.getElementById('usersSection');
    if (usersSection) {
        usersSection.style.display = isChief ? 'flex' : 'none';
    }
    
    const addUserBtn = document.getElementById('addUserBtn');
    if (addUserBtn) {
        addUserBtn.style.display = isChief ? 'flex' : 'none';
    }
    
    // Добавляем класс для режима "только просмотр"
    if (!canEdit) {
        document.body.classList.add('view-only');
    } else {
        document.body.classList.remove('view-only');
    }
}

// Получение текстового представления роли
function getRoleText(role) {
    const roleTexts = {
        [USER_ROLES.CHIEF]: 'Начальник части',
        [USER_ROLES.GUARD]: 'Начальник караула', 
        [USER_ROLES.VIEWER]: 'Просмотр'
    };
    return roleTexts[role] || role;
}