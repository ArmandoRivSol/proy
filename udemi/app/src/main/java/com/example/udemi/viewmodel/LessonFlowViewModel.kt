package com.example.udemi.viewmodel

import android.app.Application
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.example.udemi.data.local.SessionPreferences
import com.example.udemi.data.remote.RetrofitProvider
import com.example.udemi.data.remote.dto.CompleteLessonResponse
import com.example.udemi.data.remote.dto.LessonResponse
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.launch

data class LessonFlowUiState(
    val isLoading: Boolean = false,
    val lessonResponse: LessonResponse? = null,
    val error: String? = null,
    val isCompleting: Boolean = false
)

class LessonFlowViewModel(
    application: Application
) : AndroidViewModel(application) {

    private val sessionPreferences = SessionPreferences(application.applicationContext)

    private val _uiState = MutableStateFlow(LessonFlowUiState())
    val uiState: StateFlow<LessonFlowUiState> = _uiState.asStateFlow()

    fun loadLesson(
        courseId: Long,
        lessonId: Long
    ) {
        _uiState.value = _uiState.value.copy(
            isLoading = true,
            error = null
        )

        viewModelScope.launch {
            try {
                val session = sessionPreferences.sessionFlow.first()
                val token = session.token

                if (token.isNullOrBlank()) {
                    _uiState.value = LessonFlowUiState(
                        isLoading = false,
                        lessonResponse = null,
                        error = "No hay sesión activa."
                    )
                    return@launch
                }

                val bearer = "Bearer $token"

                val response = RetrofitProvider.api.getLesson(
                    bearerToken = bearer,
                    courseId = courseId,
                    lessonId = lessonId
                )

                if (!response.isSuccessful) {
                    _uiState.value = LessonFlowUiState(
                        isLoading = false,
                        lessonResponse = null,
                        error = "No se pudo cargar la lección. Código: ${response.code()}"
                    )
                    return@launch
                }

                val body = response.body()

                if (body == null) {
                    _uiState.value = LessonFlowUiState(
                        isLoading = false,
                        lessonResponse = null,
                        error = "La lección llegó vacía desde el servidor."
                    )
                    return@launch
                }

                _uiState.value = LessonFlowUiState(
                    isLoading = false,
                    lessonResponse = body,
                    error = null
                )
            } catch (e: Exception) {
                _uiState.value = LessonFlowUiState(
                    isLoading = false,
                    lessonResponse = null,
                    error = e.message ?: "Error al cargar la lección."
                )
            }
        }
    }

    fun completeLesson(
        courseId: Long,
        lessonId: Long,
        onSuccess: (CompleteLessonResponse) -> Unit
    ) {
        _uiState.value = _uiState.value.copy(
            isCompleting = true,
            error = null
        )

        viewModelScope.launch {
            try {
                val session = sessionPreferences.sessionFlow.first()
                val token = session.token

                if (token.isNullOrBlank()) {
                    _uiState.value = _uiState.value.copy(
                        isCompleting = false,
                        error = "No hay sesión activa."
                    )
                    return@launch
                }

                val bearer = "Bearer $token"

                val response = RetrofitProvider.api.completeLesson(
                    bearerToken = bearer,
                    courseId = courseId,
                    lessonId = lessonId
                )

                if (!response.isSuccessful) {
                    _uiState.value = _uiState.value.copy(
                        isCompleting = false,
                        error = "No se pudo completar la lección. Código: ${response.code()}"
                    )
                    return@launch
                }

                val body = response.body()

                if (body == null) {
                    _uiState.value = _uiState.value.copy(
                        isCompleting = false,
                        error = "La respuesta del servidor llegó vacía."
                    )
                    return@launch
                }

                val currentLesson = _uiState.value.lessonResponse?.lesson

                val updatedLessonResponse = _uiState.value.lessonResponse?.copy(
                    lesson = currentLesson?.copy(
                        is_completed = true
                    ) ?: body.next_lesson?.let {
                        _uiState.value.lessonResponse!!.lesson
                    } ?: _uiState.value.lessonResponse!!.lesson
                )

                _uiState.value = _uiState.value.copy(
                    isCompleting = false,
                    lessonResponse = updatedLessonResponse,
                    error = null
                )

                onSuccess(body)
            } catch (e: Exception) {
                _uiState.value = _uiState.value.copy(
                    isCompleting = false,
                    error = e.message ?: "Error al completar la lección."
                )
            }
        }
    }
}