package com.example.udemi.ui.components

import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Bookmark
import androidx.compose.material.icons.filled.Home
import androidx.compose.material.icons.filled.Person
import androidx.compose.material.icons.filled.School
import androidx.compose.material.icons.filled.Search
import androidx.compose.material3.Icon
import androidx.compose.material3.NavigationBar
import androidx.compose.material3.NavigationBarItem
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable

enum class StudentBottomTab {
    HOME,
    SEARCH,
    COURSES,
    LIBRARY,
    PROFILE
}

@Composable
fun StudentBottomBar(
    current: StudentBottomTab,
    onGoHome: () -> Unit,
    onGoSearch: () -> Unit,
    onGoCourses: () -> Unit,
    onGoLibrary: () -> Unit,
    onGoProfile: () -> Unit
) {
    NavigationBar {
        NavigationBarItem(
            selected = current == StudentBottomTab.HOME,
            onClick = onGoHome,
            icon = { Icon(Icons.Default.Home, contentDescription = "Inicio") },
            label = { Text("Inicio") }
        )
        NavigationBarItem(
            selected = current == StudentBottomTab.SEARCH,
            onClick = onGoSearch,
            icon = { Icon(Icons.Default.Search, contentDescription = "Buscar") },
            label = { Text("Buscar") }
        )
        NavigationBarItem(
            selected = current == StudentBottomTab.COURSES,
            onClick = onGoCourses,
            icon = { Icon(Icons.Default.School, contentDescription = "Cursos") },
            label = { Text("Cursos") }
        )
        NavigationBarItem(
            selected = current == StudentBottomTab.LIBRARY,
            onClick = onGoLibrary,
            icon = { Icon(Icons.Default.Bookmark, contentDescription = "Biblioteca") },
            label = { Text("Biblioteca") }
        )
        NavigationBarItem(
            selected = current == StudentBottomTab.PROFILE,
            onClick = onGoProfile,
            icon = { Icon(Icons.Default.Person, contentDescription = "Perfil") },
            label = { Text("Perfil") }
        )
    }
}