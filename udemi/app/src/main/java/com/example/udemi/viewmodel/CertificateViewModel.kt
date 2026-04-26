package com.example.udemi.viewmodel

import android.app.Application
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.example.udemi.data.local.SessionPreferences
import com.example.udemi.data.remote.RetrofitProvider
import com.example.udemi.data.remote.dto.StudentCertificateDto
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.launch

data class CertificateUiState(
    val isLoading: Boolean = false,
    val certificate: StudentCertificateDto? = null,
    val error: String? = null
)

class CertificateViewModel(
    application: Application
) : AndroidViewModel(application) {

    private val sessionPreferences = SessionPreferences(application.applicationContext)

    private val _uiState = MutableStateFlow(CertificateUiState())
    val uiState: StateFlow<CertificateUiState> = _uiState.asStateFlow()

    fun loadCertificate(courseId: Long) {
        _uiState.value = CertificateUiState(
            isLoading = true,
            certificate = null,
            error = null
        )

        viewModelScope.launch {
            try {
                val session = sessionPreferences.sessionFlow.first()
                val token = session.token

                if (token.isNullOrBlank()) {
                    _uiState.value = CertificateUiState(
                        isLoading = false,
                        certificate = null,
                        error = "No hay sesión activa."
                    )
                    return@launch
                }

                val bearer = "Bearer $token"

                val response = RetrofitProvider.api.getCourseCertificate(
                    bearerToken = bearer,
                    courseId = courseId
                )

                if (!response.isSuccessful) {
                    _uiState.value = CertificateUiState(
                        isLoading = false,
                        certificate = null,
                        error = "No se pudo cargar el certificado. Código: ${response.code()}"
                    )
                    return@launch
                }

                val body = response.body()

                if (body?.certificate == null) {
                    _uiState.value = CertificateUiState(
                        isLoading = false,
                        certificate = null,
                        error = "El certificado no está disponible."
                    )
                    return@launch
                }

                _uiState.value = CertificateUiState(
                    isLoading = false,
                    certificate = body.certificate,
                    error = null
                )
            } catch (e: Exception) {
                _uiState.value = CertificateUiState(
                    isLoading = false,
                    certificate = null,
                    error = e.message ?: "Error al cargar el certificado."
                )
            }
        }
    }
}