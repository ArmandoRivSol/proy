package com.example.udemi.data.local

import android.content.Context
import androidx.datastore.preferences.core.edit
import androidx.datastore.preferences.core.longPreferencesKey
import androidx.datastore.preferences.core.stringPreferencesKey
import androidx.datastore.preferences.preferencesDataStore
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.map

private val Context.sessionDataStore by preferencesDataStore(name = "session_prefs")

data class SessionData(
    val token: String? = null,
    val userId: Long? = null,
    val userName: String? = null,
    val userEmail: String? = null,
    val role: String? = null,
    val avatarUrl: String? = null
) {
    val isLoggedIn: Boolean
        get() = !token.isNullOrBlank()
}

class SessionPreferences(private val context: Context) {

    companion object {
        private val TOKEN = stringPreferencesKey("token")
        private val USER_ID = longPreferencesKey("user_id")
        private val USER_NAME = stringPreferencesKey("user_name")
        private val USER_EMAIL = stringPreferencesKey("user_email")
        private val ROLE = stringPreferencesKey("role")
        private val AVATAR_URL = stringPreferencesKey("avatar_url")
    }

    val sessionFlow: Flow<SessionData> = context.sessionDataStore.data.map { prefs ->
        SessionData(
            token = prefs[TOKEN],
            userId = prefs[USER_ID],
            userName = prefs[USER_NAME],
            userEmail = prefs[USER_EMAIL],
            role = prefs[ROLE],
            avatarUrl = prefs[AVATAR_URL]
        )
    }

    suspend fun saveSession(
        token: String,
        userId: Long,
        userName: String,
        userEmail: String,
        role: String,
        avatarUrl: String? = null
    ) {
        context.sessionDataStore.edit { prefs ->
            prefs[TOKEN] = token
            prefs[USER_ID] = userId
            prefs[USER_NAME] = userName
            prefs[USER_EMAIL] = userEmail
            prefs[ROLE] = role
            if (avatarUrl != null) {
                prefs[AVATAR_URL] = avatarUrl
            } else {
                prefs.remove(AVATAR_URL)
            }
        }
    }

    suspend fun clearSession() {
        context.sessionDataStore.edit { prefs ->
            prefs.clear()
        }
    }
}