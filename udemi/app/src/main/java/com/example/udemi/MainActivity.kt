package com.example.udemi

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.viewModels
import androidx.compose.foundation.isSystemInDarkTheme
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import com.example.udemi.navigation.AppNavigation
import com.example.udemi.ui.theme.UdemiTheme
import com.example.udemi.viewmodel.AppViewModel
import com.example.udemi.viewmodel.SessionViewModel

class MainActivity : ComponentActivity() {

    private val appViewModel: AppViewModel by viewModels()
    private val sessionViewModel: SessionViewModel by viewModels()

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        setContent {
            val savedDarkMode by appViewModel.isDarkMode.collectAsState()
            val session by sessionViewModel.session.collectAsState()

            val currentDarkMode = savedDarkMode ?: isSystemInDarkTheme()

            UdemiTheme(darkThemeOverride = savedDarkMode) {
                AppNavigation(
                    darkModeEnabled = currentDarkMode,
                    onToggleDarkMode = { enabled ->
                        appViewModel.setDarkMode(enabled)
                    },
                    isLoggedIn = session.isLoggedIn
                )
            }
        }
    }
}