# Ejercicios en PHP

11 ejercicios implementados con el patrón **MVC (Modelo-Vista-Controlador)** en PHP.

**Autor:** Julian Alberto Davila Machado

---

## Requisitos

- PHP 7.4 o superior
- Navegador web

---

## Instalación y Ejecución

### 1. Verificar PHP

Abre tu terminal y verifica que tienes PHP instalado:

```bash
php -v
```

### 2. Navegar al proyecto

```bash
cd /ejercicios-mvc
```

### 3. Iniciar servidor PHP

```bash
php -S localhost:8000
```

### 4. Abrir en el navegador

Visita: [http://localhost:8000](http://localhost:8000)

---

## Lista de Ejercicios

1. **Lista de Tareas** - Agregar, eliminar y marcar tareas como completadas
2. **Calculadora de Propinas** - Calcular propinas automáticamente
3. **Generador de Contraseñas** - Generar contraseñas seguras aleatorias
4. **Gestor de Gastos** - Registrar y categorizar gastos mensuales
5. **Sistema de Reservas** - Reservar citas con disponibilidad en tiempo real
6. **Gestor de Notas** - Crear notas con categorías y búsqueda
7. **Calendario de Eventos** - Agregar y gestionar eventos
8. **Plataforma de Recetas** - Buscar y filtrar recetas de cocina
9. **Juego de Memoria** - Juego con diferentes niveles de dificultad
10. **Plataforma de Encuestas** - Crear y responder encuestas
11. **Cronómetro Online** - Cronómetro con registro de vueltas

---

## Estructura del Proyecto

```
ejercicios-mvc/
├── index.php                 # Punto de entrada
├── controllers/              # Controladores (lógica)
│   ├── BaseController.php
│   ├── Exercise_1_Controller.php
│   └── ...
├── models/                   # Modelos (datos)
│   ├── Exercise_1_Model.php
│   └── ...
└── views/                    # Vistas (presentación)
    ├── index.php
    ├── exercise_1/
    │   └── index.php
    └── resources/
        └── css/
            └── style.css
```
