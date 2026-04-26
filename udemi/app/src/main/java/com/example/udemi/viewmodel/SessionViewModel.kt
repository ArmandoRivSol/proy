package com.example.udemi.viewmodel

import android.app.Application
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.example.udemi.data.local.SessionData
import com.example.udemi.data.local.SessionPreferences
import com.example.udemi.data.remote.RetrofitProvider
import com.example.udemi.data.repository.AuthRepository
import kotlinx.coroutines.flow.SharingStarted
import kotlinx.coroutines.flow.stateIn
import kotlinx.coroutines.launch

class SessionViewModel(application: Application) : AndroidViewModel(application) {

    private val sessionPreferences = SessionPreferences(application.applicationContext)

    private val repository = AuthRepository(
        api = RetrofitProvider.api,
        sessionPreferences = sessionPreferences,
        context = application.applicationContext
    )

    val session = repository.sessionFlow.stateIn(
        scope = viewModelScope,
        started = SharingStarted.WhileSubscribed(5000),
        initialValue = SessionData()
    )

    fun login(
        email: String,
        password: String,
        onResult: (Result<Unit>) -> Unit
    ) {
        viewModelScope.launch {
            onResult(repository.login(email, password))
        }
    }

    fun register(
        name: String,
        email: String,
        password: String,
        confirmPassword: String,
        onResult: (Result<Unit>) -> Unit
    ) {
        viewModelScope.launch {
            onResult(
                repository.register(
                    name = name,
                    email = email,
                    password = password,
                    confirmPassword = confirmPassword
                )
            )
        }
    }

    fun refreshMe(
        onResult: (Result<SessionData>) -> Unit = {}
    ) {
        viewModelScope.launch {
            onResult(repository.getMe())
        }
    }

    fun logout(
        onResult: (Result<Unit>) -> Unit = {}
    ) {
        viewModelScope.launch {
            onResult(repository.logout(session.value.token))
        }
    }
}