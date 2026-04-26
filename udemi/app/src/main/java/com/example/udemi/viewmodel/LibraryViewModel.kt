package com.example.udemi.viewmodel

import android.app.Application
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.example.udemi.data.local.SessionPreferences
import com.example.udemi.data.remote.RetrofitProvider
import com.example.udemi.data.remote.dto.StudentCertificateDto
import com.example.udemi.data.remote.dto.StudentEnrollmentDto
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.launch

data class LibraryUiState(
    val isLoading: Boolean = false,
    val enrollments: List<StudentEnrollmentDto> = emptyList(),
    val certificates: List<StudentCertificateDto> = emptyList(),
    val error: String? = null
)

class LibraryViewModel(
    application: Application
) : AndroidViewModel(application) {

    private val sessionPreferences = SessionPreferences(application.applicationContext)

    private val _uiState = MutableStateFlow(LibraryUiState())
    val uiState: StateFlow<LibraryUiState> = _uiState.asStateFlow()

    fun loadLibrary() {
        _uiState.value = _uiState.value.copy(
            isLoading = true,
            error = null
        )

        viewModelScope.launch {
            try {
                val session = sessionPreferences.sessionFlow.first()
                val token = session.token

                if (token.isNullOrBlank()) {
                    _uiState.value = LibraryUiState(
                        isLoading = false,
                        error = "No hay sesión activa."
                    )
                    return@launch
                }

                val bearer = "Bearer $token"

                val enrollmentsResponse = RetrofitProvider.api.getStudentEnrollments(bearer)
                val certificatesResponse = RetrofitProvider.api.getStudentCertificates(bearer)

                if (!enrollmentsResponse.isSuccessful) {
                    _uiState.value = LibraryUiState(
                        isLoading = false,
                        error = "No se pudieron cargar tus cursos. Código: ${enrollmentsResponse.code()}"
                    )
                    return@launch
                }

                if (!certificatesResponse.isSuccessful) {
                    _uiState.value = LibraryUiState(
                        isLoading = false,
                        error = "No se pudieron cargar tus certificados. Código: ${certificatesResponse.code()}"
                    )
                    return@launch
                }

                _uiState.value = LibraryUiState(
                    isLoading = false,
                    enrollments = enrollmentsResponse.body()?.enrollments.orEmpty(),
                    certificates = certificatesResponse.body()?.certificates.orEmpty(),
                    error = null
                )
            } catch (e: Exception) {
                _uiState.value = LibraryUiState(
                    isLoading = false,
                    error = e.message ?: "Error al cargar biblioteca."
                )
            }
        }
    }
}