package com.example.udemi.data

import androidx.compose.runtime.mutableStateListOf
import com.example.udemi.model.CourseDetailData
import com.example.udemi.model.Lesson
import com.example.udemi.model.Course

object FakeCourseRepository {

    private val courses = mutableStateListOf(
        CourseDetailData(
            id = 1,
            title = "Kotlin desde cero",
            teacher = "Carlos Ramírez",
            category = "Desarrollo",
            duration = "8h 20m",
            progress = 2f / 6f,
            totalLessons = 6,
            description = "Aprende Kotlin desde los fundamentos. Este curso te guía paso a paso por variables, funciones, condicionales, ciclos y estructuras esenciales para empezar a desarrollar aplicaciones modernas.",
            lessons = listOf(
                Lesson(1, "Introducción a Kotlin", "18 min", true),
                Lesson(2, "Variables y tipos de datos", "24 min", true),
                Lesson(3, "Condicionales y operadores", "21 min", false),
                Lesson(4, "Ciclos y repeticiones", "26 min", false),
                Lesson(5, "Funciones en Kotlin", "32 min", false),
                Lesson(6, "Proyecto final básico", "40 min", false)
            )
        ),
        CourseDetailData(
            id = 2,
            title = "Android con Jetpack Compose",
            teacher = "Ana Torres",
            category = "Mobile",
            duration = "12h 10m",
            progress = 4f / 7f,
            totalLessons = 7,
            description = "Construye interfaces modernas en Android usando Jetpack Compose. Conoce layouts, estados, navegación y componentes visuales reutilizables para apps escalables.",
            lessons = listOf(
                Lesson(1, "Introducción a Compose", "20 min", true),
                Lesson(2, "Column, Row y Box", "28 min", true),
                Lesson(3, "Estados en Compose", "30 min", true),
                Lesson(4, "Componentes reutilizables", "22 min", true),
                Lesson(5, "Navigation Compose", "34 min", false),
                Lesson(6, "Tema oscuro y estilos", "25 min", false),
                Lesson(7, "Pantalla final del proyecto", "36 min", false)
            )
        ),
        CourseDetailData(
            id = 3,
            title = "Consumo de APIs en Android",
            teacher = "Luis Pérez",
            category = "Backend/API",
            duration = "6h 40m",
            progress = 1f / 5f,
            totalLessons = 5,
            description = "Aprende a conectar tu aplicación Android con una API REST. Verás peticiones HTTP, Retrofit, manejo de respuestas, errores y modelado de datos.",
            lessons = listOf(
                Lesson(1, "¿Qué es una API REST?", "15 min", true),
                Lesson(2, "Configurando Retrofit", "27 min", false),
                Lesson(3, "Endpoints y modelos", "22 min", false),
                Lesson(4, "Manejo de errores", "19 min", false),
                Lesson(5, "Integración final", "31 min", false)
            )
        )
    )

    fun getCourseDetailById(courseId: Int): CourseDetailData {
        return courses.firstOrNull { it.id == courseId } ?: courses.first()
    }

    fun getFirstAvailableLessonIndex(course: CourseDetailData): Int {
        val firstIncomplete = course.lessons.indexOfFirst { !it.isCompleted }

        return when {
            course.lessons.isEmpty() -> 0
            firstIncomplete == -1 -> course.lessons.lastIndex
            else -> firstIncomplete
        }
    }

    fun isLessonUnlocked(index: Int, firstAvailableIndex: Int): Boolean {
        return index <= firstAvailableIndex
    }

    fun markLessonCompleted(courseId: Int, lessonIndex: Int) {
        val courseIndex = courses.indexOfFirst { it.id == courseId }
        if (courseIndex == -1) return

        val currentCourse = courses[courseIndex]
        if (lessonIndex !in currentCourse.lessons.indices) return
        if (currentCourse.lessons[lessonIndex].isCompleted) return

        val updatedLessons = currentCourse.lessons.mapIndexed { index, lesson ->
            if (index == lessonIndex) {
                lesson.copy(isCompleted = true)
            } else {
                lesson
            }
        }

        val updatedProgress =
            updatedLessons.count { it.isCompleted }.toFloat() / updatedLessons.size.toFloat()

        courses[courseIndex] = currentCourse.copy(
            lessons = updatedLessons,
            progress = updatedProgress
        )
    }

    fun getOverallProgress(courseId: Int): Float {
        val course = getCourseDetailById(courseId)
        if (course.lessons.isEmpty()) return 0f

        return course.lessons.count { it.isCompleted }.toFloat() / course.lessons.size.toFloat()
    }

    fun isCourseCompleted(courseId: Int): Boolean {
        val course = getCourseDetailById(courseId)
        return course.lessons.all { it.isCompleted }
    }
    fun getCatalogCourses(): List<Course> {
        return courses.map {
            Course(
                id = it.id,
                title = it.title,
                teacher = it.teacher,
                category = it.category,
                duration = it.duration,
                progress = it.progress,
                lessons = it.totalLessons
            )
        }
    }
}