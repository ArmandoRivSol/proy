package com.example.udemi.viewmodel

import android.app.Application
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.example.udemi.data.local.SessionPreferences
import com.example.udemi.data.remote.RetrofitProvider
import com.example.udemi.data.remote.dto.ReviewRequest
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.launch

data class ReviewUiState(
    val isLoading: Boolean = false,
    val isSent: Boolean = false,
    val error: String? = null
)

class ReviewViewModel(
    application: Application
) : AndroidViewModel(application) {

    private val sessionPreferences = SessionPreferences(application.applicationContext)

    private val _uiState = MutableStateFlow(ReviewUiState())
    val uiState: StateFlow<ReviewUiState> = _uiState.asStateFlow()

    fun submitReview(
        courseId: Long,
        rating: Int,
        comment: String,
        onSuccess: () -> Unit
    ) {
        if (rating < 1 || rating > 5) {
            _uiState.value = ReviewUiState(
                isLoading = false,
                isSent = false,
                error = "Selecciona una calificación entre 1 y 5 estrellas."
            )
            return
        }

        if (comment.trim().length < 10) {
            _uiState.value = ReviewUiState(
                isLoading = false,
                isSent = false,
                error = "Escribe un comentario de al menos 10 caracteres."
            )
            return
        }

        _uiState.value = ReviewUiState(
            isLoading = true,
            isSent = false,
            error = null
        )

        viewModelScope.launch {
            try {
                val session = sessionPreferences.sessionFlow.first()
                val token = session.token

                if (token.isNullOrBlank()) {
                    _uiState.value = ReviewUiState(
                        isLoading = false,
                        isSent = false,
                        error = "No hay sesión activa."
                    )
                    return@launch
                }

                val bearer = "Bearer $token"

                val response = RetrofitProvider.api.submitReview(
                    bearerToken = bearer,
                    courseId = courseId,
                    body = ReviewRequest(
                        rating = rating,
                        comment = comment.trim()
                    )
                )

                if (!response.isSuccessful) {
                    _uiState.value = ReviewUiState(
                        isLoading = false,
                        isSent = false,
                        error = "No se pudo enviar la reseña. Código: ${response.code()}"
                    )
                    return@launch
                }

                _uiState.value = ReviewUiState(
                    isLoading = false,
                    isSent = true,
                    error = null
                )

                onSuccess()
            } catch (e: Exception) {
                _uiState.value = ReviewUiState(
                    isLoading = false,
                    isSent = false,
                    error = e.message ?: "Error al enviar la reseña."
                )
            }
        }
    }

    fun clearError() {
        _uiState.value = _uiState.value.copy(error = null)
    }
}