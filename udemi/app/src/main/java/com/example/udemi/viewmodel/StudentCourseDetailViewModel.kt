package com.example.udemi.viewmodel

import android.app.Application
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.example.udemi.data.local.SessionPreferences
import com.example.udemi.data.remote.RetrofitProvider
import com.example.udemi.data.remote.dto.StudentCourseDetailDto
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.launch

data class StudentCourseDetailUiState(
    val isLoading: Boolean = false,
    val course: StudentCourseDetailDto? = null,
    val error: String? = null,
    val isEnrolling: Boolean = false
)

class StudentCourseDetailViewModel(
    application: Application
) : AndroidViewModel(application) {

    private val sessionPreferences = SessionPreferences(application.applicationContext)

    private val _uiState = MutableStateFlow(StudentCourseDetailUiState())
    val uiState: StateFlow<StudentCourseDetailUiState> = _uiState.asStateFlow()

    fun loadCourse(courseId: Long) {
        _uiState.value = _uiState.value.copy(
            isLoading = true,
            error = null
        )

        viewModelScope.launch {
            try {
                val session = sessionPreferences.sessionFlow.first()
                val token = session.token

                if (token.isNullOrBlank()) {
                    _uiState.value = StudentCourseDetailUiState(
                        isLoading = false,
                        course = null,
                        error = "No hay sesión activa."
                    )
                    return@launch
                }

                val bearer = "Bearer $token"

                val response = RetrofitProvider.api.getStudentCourseDetail(
                    bearerToken = bearer,
                    courseId = courseId
                )

                if (!response.isSuccessful) {
                    _uiState.value = StudentCourseDetailUiState(
                        isLoading = false,
                        course = null,
                        error = "No se pudo cargar el curso. Código: ${response.code()}"
                    )
                    return@launch
                }

                val body = response.body()

                if (body?.course == null) {
                    _uiState.value = StudentCourseDetailUiState(
                        isLoading = false,
                        course = null,
                        error = "El curso llegó vacío desde el servidor."
                    )
                    return@launch
                }

                _uiState.value = StudentCourseDetailUiState(
                    isLoading = false,
                    course = body.course,
                    error = null
                )
            } catch (e: Exception) {
                _uiState.value = StudentCourseDetailUiState(
                    isLoading = false,
                    course = null,
                    error = e.message ?: "Error al cargar el curso."
                )
            }
        }
    }

    fun enrollCourse(
        courseId: Long,
        onSuccess: () -> Unit
    ) {
        _uiState.value = _uiState.value.copy(
            isEnrolling = true,
            error = null
        )

        viewModelScope.launch {
            try {
                val session = sessionPreferences.sessionFlow.first()
                val token = session.token

                if (token.isNullOrBlank()) {
                    _uiState.value = _uiState.value.copy(
                        isEnrolling = false,
                        error = "No hay sesión activa."
                    )
                    return@launch
                }

                val bearer = "Bearer $token"

                val response = RetrofitProvider.api.enrollCourse(
                    bearerToken = bearer,
                    courseId = courseId
                )

                if (!response.isSuccessful) {
                    _uiState.value = _uiState.value.copy(
                        isEnrolling = false,
                        error = "No se pudo inscribir al curso. Código: ${response.code()}"
                    )
                    return@launch
                }

                _uiState.value = _uiState.value.copy(
                    isEnrolling = false,
                    course = _uiState.value.course?.copy(
                        enrolled = true,
                        enrollment_status = "active"
                    ),
                    error = null
                )

                onSuccess()
            } catch (e: Exception) {
                _uiState.value = _uiState.value.copy(
                    isEnrolling = false,
                    error = e.message ?: "Error al inscribirte al curso."
                )
            }
        }
    }
}