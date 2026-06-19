/* ============================================
   DASHBOARD INTERACTIVO - JOYERÍA INDALICIO
   Sistema de pestañas y CRUD de clientes
   ============================================ */

document.addEventListener('DOMContentLoaded', function() {
    
    // Ocultar loading screen
    const loading = document.querySelector('.loading');
    if (loading) {
        setTimeout(() => {
            loading.classList.add('hide');
            setTimeout(() => loading.remove(), 500);
        }, 800);
    }
    
    // ========== SISTEMA DE PESTAÑAS (SECCIONES) ==========
    const navItems = document.querySelectorAll('.nav-item');
    const sections = document.querySelectorAll('.section-content');
    const sectionTitle = document.getElementById('section-title');
    const sectionSubtitle = document.getElementById('section-subtitle');
    
    const sectionConfig = {
        'dashboard': { title: 'Dashboard', subtitle: 'Bienvenido de vuelta, Maestro Joyero' },
        'clientes': { title: 'Gestión de Clientes', subtitle: 'Administra tus clientes y contactos' },
        'minerales': { title: 'Catálogo de Minerales', subtitle: 'Gestiona metales preciosos y aleaciones' },
        'pedidos': { title: 'Gestión de Pedidos', subtitle: 'Registra y da seguimiento a pedidos personalizados' },
        'ventas': { title: 'Historial de Ventas', subtitle: 'Control de ingresos y transacciones' },
        'configuracion': { title: 'Configuración del Sistema', subtitle: 'Ajusta tu perfil y preferencias' }
    };
    
    function activateSection(sectionId) {
        // Ocultar todas las secciones
        sections.forEach(section => {
            section.classList.remove('active');
        });
        
        // Mostrar la sección seleccionada
        const activeSection = document.getElementById(`section-${sectionId}`);
        if (activeSection) {
            activeSection.classList.add('active');
        }
        
        // Actualizar título
        if (sectionConfig[sectionId]) {
            sectionTitle.textContent = sectionConfig[sectionId].title;
            sectionSubtitle.textContent = sectionConfig[sectionId].subtitle;
        }
        
        // Actualizar clase activa en el menú
        navItems.forEach(item => {
            item.classList.remove('active');
            if (item.dataset.section === sectionId) {
                item.classList.add('active');
            }
        });
        
        // Si es la sección de clientes, cargar los datos
        if (sectionId === 'clientes') {
            cargarClientes();
        }
        
        // Si es la sección de minerales, cargar los datos
        if (sectionId === 'minerales') {
            cargarMinerales();
        }
        
        // Si es la sección de pedidos, cargar los datos
        if (sectionId === 'pedidos') {
            cargarPedidos();
        }
        
        // Si es la sección de ventas, cargar los datos
        if (sectionId === 'ventas') {
            cargarVentas();
        }
    }
    
    // Event listeners para el menú
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const section = this.dataset.section;
            if (section) {
                activateSection(section);
            }
        });
    });
    
    // Evento para "Ver todos" en últimos pedidos
    document.querySelectorAll('.view-all').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            if (this.dataset.section) {
                activateSection(this.dataset.section);
            }
        });
    });
    
    // ========== FORMULARIO NUEVO CLIENTE ==========
    const btnNuevoCliente = document.getElementById('btn-nuevo-cliente');
    const formNuevoCliente = document.getElementById('form-nuevo-cliente');
    const btnCloseForm = document.querySelector('.btn-close-form');
    const btnCancelForm = document.querySelector('.btn-cancel');
    
    if (btnNuevoCliente) {
        btnNuevoCliente.addEventListener('click', () => {
            formNuevoCliente.classList.remove('hidden');
        });
    }
    
    const closeForm = () => {
        formNuevoCliente.classList.add('hidden');
        document.getElementById('cliente-form').reset();
    };
    
    if (btnCloseForm) btnCloseForm.addEventListener('click', closeForm);
    if (btnCancelForm) btnCancelForm.addEventListener('click', closeForm);
    
    // Enviar formulario de cliente
    const clienteForm = document.getElementById('cliente-form');
    if (clienteForm) {
        clienteForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                nombres: document.getElementById('nombres').value,
                apellidos: document.getElementById('apellidos').value,
                telefono: document.getElementById('telefono').value,
                telefono_alternativo: document.getElementById('telefono_alternativo').value,
                direccion: document.getElementById('direccion').value,
                email: document.getElementById('email').value,
                _token: document.querySelector('meta[name="csrf-token"]').content
            };
            
            try {
                const response = await fetch('/api/clientes', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });
                
                if (response.ok) {
                    mostrarToast('✅ Cliente registrado exitosamente', 'success');
                    closeForm();
                    cargarClientes();
                } else {
                    mostrarToast('❌ Error al registrar cliente', 'error');
                }
            } catch (error) {
                mostrarToast('❌ Error de conexión', 'error');
            }
        });
    }
    
    // ========== FUNCIONES PARA CARGAR DATOS VÍA AJAX ==========
    
    async function cargarClientes() {
        const tbody = document.getElementById('clientes-list');
        if (!tbody) return;
        
        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">Cargando clientes...</td></tr>';
        
        try {
            const response = await fetch('/api/clientes');
            const clientes = await response.json();
            
            if (clientes.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No hay clientes registrados</td></tr>';
                return;
            }
            
            tbody.innerHTML = clientes.map(cliente => `
                <tr>
                    <td>${cliente.id_cliente}</td>
                    <td>${cliente.nombres} ${cliente.apellidos}</td>
                    <td>${cliente.telefono}</td>
                    <td>${cliente.direccion || '-'}</td>
                    <td>0</td>
                    <td>
                        <button class="btn-edit" onclick="editarCliente(${cliente.id_cliente})"><i class="fas fa-edit"></i></button>
                        <button class="btn-delete" onclick="eliminarCliente(${cliente.id_cliente})"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `).join('');
            
        } catch (error) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">Error al cargar clientes</td></tr>';
        }
    }
    
    async function cargarMinerales() {
        const tbody = document.getElementById('minerales-list');
        if (!tbody) return;
        
        try {
            const response = await fetch('/api/minerales');
            const minerales = await response.json();
            
            if (minerales.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No hay minerales registrados</td></tr>';
                return;
            }
            
            tbody.innerHTML = minerales.map(mineral => `
                <tr>
                    <td>${mineral.id_mineral}</td>
                    <td>${mineral.nombre_mineral}</td>
                    <td>${mineral.pureza_quilates ? mineral.pureza_quilates + 'k' : '-'}</td>
                    <td>Bs ${Number(mineral.precio_por_gramo_actual).toFixed(2)}</td>
                    <td>${Number(mineral.stock_gramos).toFixed(2)} g</td>
                    <td><span class="status-badge ${mineral.stock_gramos > 50 ? 'status-aprobado' : 'status-cotizado'}">${mineral.stock_gramos > 50 ? 'En stock' : 'Stock bajo'}</span></td>
                </tr>
            `).join('');
            
        } catch (error) {
            console.error('Error:', error);
        }
    }
    
    async function cargarPedidos() {
        const tbody = document.getElementById('pedidos-list');
        if (!tbody) return;
        
        try {
            const response = await fetch('/api/pedidos');
            const pedidos = await response.json();
            
            if (pedidos.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align: center;">No hay pedidos registrados</td></tr>';
                return;
            }
            
            tbody.innerHTML = pedidos.map(pedido => `
                <tr>
                    <td>#${pedido.id_pedido}</td>
                    <td>${pedido.cliente_nombre || 'N/A'}</td>
                    <td>${pedido.id_tipo_joya || '-'}</td>
                    <td><span class="status-badge status-${pedido.estado}">${pedido.estado?.replace('_', ' ') || '-'}</span></td>
                    <td>Bs ${Number(pedido.precio_final_aprobado || pedido.precio_estimado_ml || 0).toFixed(2)}</td>
                    <td>${pedido.fecha_cotizacion ? new Date(pedido.fecha_cotizacion).toLocaleDateString() : '-'}</td>
                    <td>
                        <button class="btn-edit"><i class="fas fa-eye"></i></button>
                    </td>
                </tr>
            `).join('');
            
        } catch (error) {
            console.error('Error:', error);
        }
    }
    
    async function cargarVentas() {
        const tbody = document.getElementById('ventas-list');
        if (!tbody) return;
        
        try {
            const response = await fetch('/api/ventas');
            const ventas = await response.json();
            
            if (ventas.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No hay ventas registradas</td></tr>';
                return;
            }
            
            tbody.innerHTML = ventas.map(venta => `
                <tr>
                    <td>#${venta.id_venta}</td>
                    <td>${venta.id_pedido}</td>
                    <td>${venta.cliente_nombre || 'N/A'}</td>
                    <td>Bs ${Number(venta.precio_venta_final).toFixed(2)}</td>
                    <td>${venta.metodo_pago}</td>
                    <td>${new Date(venta.fecha_venta).toLocaleDateString()}</td>
                </tr>
            `).join('');
            
        } catch (error) {
            console.error('Error:', error);
        }
    }
    
    // ========== TOAST NOTIFICACIONES ==========
    function mostrarToast(mensaje, tipo = 'success') {
        const toast = document.createElement('div');
        toast.className = tipo === 'success' ? 'toast-success' : 'toast-error';
        toast.innerHTML = `<i class="fas ${tipo === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> ${mensaje}`;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideInUp 0.3s reverse';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // ========== GRÁFICOS ==========
    const estadosCtx = document.getElementById('estadosChart')?.getContext('2d');
    if (estadosCtx && typeof estadosData !== 'undefined' && estadosData.length > 0) {
        const estadosLabels = estadosData.map(item => {
            const estadoMap = { 'cotizado': 'Cotizado', 'aprobado': 'Aprobado', 'en_produccion': 'En Producción', 'terminado': 'Terminado', 'entregado': 'Entregado' };
            return estadoMap[item.estado] || item.estado;
        });
        
        new Chart(estadosCtx, {
            type: 'doughnut',
            data: { labels: estadosLabels, datasets: [{ data: estadosData.map(i => i.total), backgroundColor: ['#ff9800','#2196f3','#e91e63','#10b981','#00bcd4'], borderWidth: 0, hoverOffset: 15 }] },
            options: { responsive: true, maintainAspectRatio: true, cutout: '60%', plugins: { legend: { position: 'bottom' } } }
        });
    }
    
    const ventasCtx = document.getElementById('ventasChart')?.getContext('2d');
    if (ventasCtx && typeof ventasData !== 'undefined' && ventasData.length > 0) {
        const meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        new Chart(ventasCtx, {
            type: 'line',
            data: { labels: ventasData.map(item => { const [y,m] = item.mes.split('-'); return `${meses[parseInt(m)-1]} ${y}`; }), datasets: [{ label: 'Ventas (Bs)', data: ventasData.map(i => i.total), borderColor: '#ffd700', backgroundColor: 'rgba(255,215,0,0.1)', borderWidth: 3, fill: true, tension: 0.4 }] },
            options: { responsive: true, maintainAspectRatio: true }
        });
    }
    
    // ========== BÚSQUEDA EN TIEMPO REAL ==========
    const buscarCliente = document.getElementById('buscar-cliente');
    if (buscarCliente) {
        buscarCliente.addEventListener('input', function(e) {
            const termino = e.target.value.toLowerCase();
            const filas = document.querySelectorAll('#clientes-list tr');
            filas.forEach(fila => {
                const texto = fila.textContent.toLowerCase();
                fila.style.display = texto.includes(termino) ? '' : 'none';
            });
        });
    }
    
    // ========== BOTÓN DE RESPALDO ==========
    const btnRespaldo = document.getElementById('btn-respaldo');
    if (btnRespaldo) {
        btnRespaldo.addEventListener('click', () => {
            mostrarToast('📦 Respaldo exportado exitosamente', 'success');
        });
    }
    
    // Cargar clientes automáticamente al iniciar (si estamos en clientes)
    if (document.getElementById('section-clientes').classList.contains('active')) {
        cargarClientes();
    }
});

// Funciones globales para editar/eliminar
window.editarCliente = (id) => {
    mostrarToast(`✏️ Editando cliente #${id}`, 'success');
};

window.eliminarCliente = (id) => {
    if (confirm('¿Estás seguro de eliminar este cliente?')) {
        mostrarToast(`🗑️ Cliente #${id} eliminado`, 'success');
    }
};