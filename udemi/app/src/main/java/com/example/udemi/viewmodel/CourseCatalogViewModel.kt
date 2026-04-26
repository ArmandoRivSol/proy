package com.example.udemi.viewmodel

import android.app.Application
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.example.udemi.data.remote.RetrofitProvider
import com.example.udemi.data.remote.dto.CourseListItemDto
import com.example.udemi.data.repository.CourseRepository
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch

data class CourseCatalogUiState(
    val isLoading: Boolean = false,
    val courses: List<CourseListItemDto> = emptyList(),
    val error: String? = null
)

class CourseCatalogViewModel(application: Application) : AndroidViewModel(application) {

    private val repository = CourseRepository(RetrofitProvider.api)

    private val _uiState = MutableStateFlow(CourseCatalogUiState(isLoading = true))
    val uiState: StateFlow<CourseCatalogUiState> = _uiState.asStateFlow()

    init {
        loadCourses()
    }

    fun loadCourses() {
        viewModelScope.launch {
            _uiState.value = _uiState.value.copy(isLoading = true, error = null)

            val result = repository.getCourses()

            _uiState.value = if (result.isSuccess) {
                CourseCatalogUiState(
                    isLoading = false,
                    courses = result.getOrDefault(emptyList())
                )
            } else {
                CourseCatalogUiState(
                    isLoading = false,
                    error = result.exceptionOrNull()?.message ?: "No se pudieron cargar los cursos"
                )
            }
        }
    }
}