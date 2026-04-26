package com.example.udemi.viewmodel

import android.app.Application
import android.net.Uri
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.example.udemi.data.local.SessionData
import com.example.udemi.data.local.SessionPreferences
import com.example.udemi.data.remote.RetrofitProvider
import com.example.udemi.data.repository.AuthRepository
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch

data class ProfileUiState(
    val isLoading: Boolean = false,
    val isSaving: Boolean = false,
    val isUploadingAvatar: Boolean = false,
    val isChangingPassword: Boolean = false,
    val session: SessionData = SessionData(),
    val error: String? = null,
    val successMessage: String? = null
)

class ProfileViewModel(application: Application) : AndroidViewModel(application) {

    private val sessionPreferences = SessionPreferences(application.applicationContext)
    private val repository = AuthRepository(
        api = RetrofitProvider.api,
        sessionPreferences = sessionPreferences,
        context = application.applicationContext
    )

    private val _uiState = MutableStateFlow(ProfileUiState(isLoading = true))
    val uiState: StateFlow<ProfileUiState> = _uiState.asStateFlow()

    init {
        loadProfile()
    }

    fun loadProfile() {
        viewModelScope.launch {
            _uiState.value = _uiState.value.copy(isLoading = true, error = null, successMessage = null)

            val result = repository.getMe()

            _uiState.value = if (result.isSuccess) {
                _uiState.value.copy(
                    isLoading = false,
                    session = result.getOrDefault(SessionData())
                )
            } else {
                _uiState.value.copy(
                    isLoading = false,
                    error = result.exceptionOrNull()?.message ?: "No se pudo cargar el perfil"
                )
            }
        }
    }

    fun updateProfile(
        name: String,
        email: String,
        theme: String?
    ) {
        viewModelScope.launch {
            _uiState.value = _uiState.value.copy(isSaving = true, error = null, successMessage = null)

            val result = repository.updateProfile(name, email, theme)

            if (result.isSuccess) {
                val refreshed = repository.getMe()
                _uiState.value = _uiState.value.copy(
                    isSaving = false,
                    session = refreshed.getOrDefault(_uiState.value.session),
                    successMessage = "Perfil actualizado"
                )
            } else {
                _uiState.value = _uiState.value.copy(
                    isSaving = false,
                    error = result.exceptionOrNull()?.message ?: "No se pudo actualizar el perfil"
                )
            }
        }
    }

    fun uploadAvatar(uri: Uri) {
        viewModelScope.launch {
            _uiState.value = _uiState.value.copy(
                isUploadingAvatar = true,
                error = null,
                successMessage = null
            )

            val result = repository.uploadAvatar(uri)

            if (result.isSuccess) {
                val refreshed = repository.getMe()
                _uiState.value = _uiState.value.copy(
                    isUploadingAvatar = false,
                    session = refreshed.getOrDefault(_uiState.value.session),
                    successMessage = "Avatar actualizado"
                )
            } else {
                _uiState.value = _uiState.value.copy(
                    isUploadingAvatar = false,
                    error = result.exceptionOrNull()?.message ?: "No se pudo subir el avatar"
                )
            }
        }
    }

    fun updatePassword(
        currentPassword: String,
        newPassword: String,
        confirmPassword: String
    ) {
        viewModelScope.launch {
            _uiState.value = _uiState.value.copy(
                isChangingPassword = true,
                error = null,
                successMessage = null
            )

            val result = repository.updatePassword(
                currentPassword = currentPassword,
                newPassword = newPassword,
                confirmPassword = confirmPassword
            )

            _uiState.value = if (result.isSuccess) {
                _uiState.value.copy(
                    isChangingPassword = false,
                    successMessage = "Contraseña actualizada"
                )
            } else {
                _uiState.value.copy(
                    isChangingPassword = false,
                    error = result.exceptionOrNull()?.message ?: "No se pudo cambiar la contraseña"
                )
            }
        }
    }

    fun logout(onDone: () -> Unit) {
        viewModelScope.launch {
            repository.logout(_uiState.value.session.token)
            onDone()
        }
    }

    fun clearMessages() {
        _uiState.value = _uiState.value.copy(error = null, successMessage = null)
    }
}