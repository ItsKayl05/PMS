<template>
  <q-page class="q-pa-md">
    <div class="row items-center q-mb-lg">
      <h4 class="q-ma-none">Projects</h4>
      <q-space />
      <q-btn color="primary" label="New Project" icon="add" @click="showProjectForm = true" />
    </div>

    <!-- New Project Form -->
    <q-dialog v-model="showProjectForm" persistent>
      <q-card style="min-width: 400px">
        <q-card-section>
          <div class="text-h6">Create New Project</div>
        </q-card-section>

        <q-card-section class="q-pt-none">
          <q-input 
            v-model="newProject.name" 
            label="Project Name" 
            outlined 
            dense 
            class="q-mb-md"
          />
          <q-input 
            v-model="newProject.description" 
            label="Description" 
            outlined 
            dense 
            type="textarea"
            class="q-mb-md"
          />
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cancel" @click="showProjectForm = false" />
          <q-btn flat label="Create" color="primary" @click="createProject" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- Projects List -->
    <div v-if="projects.length === 0" class="text-center text-grey q-mt-lg">
      <p>No projects yet. Create one to get started!</p>
    </div>

    <div class="row q-col-gutter-md">
      <div v-for="project in projects" :key="project.id" class="col-xs-12 col-sm-6 col-md-4">
        <q-card class="cursor-pointer" @click="navigateToProject(project)">
          <q-card-section>
            <div class="text-h6">{{ project.name }}</div>
            <div class="text-caption text-grey">By {{ project.owner?.name || 'Unknown' }}</div>
          </q-card-section>

          <q-card-section class="q-pt-none">
            <p class="q-ma-none">{{ project.description }}</p>
          </q-card-section>

          <q-card-section class="q-pt-none">
            <q-chip 
              :color="getStatusColor(project.status)" 
              text-color="white" 
              size="sm"
            >
              {{ project.status }}
            </q-chip>
            <q-chip 
              color="info" 
              text-color="white" 
              size="sm" 
              class="q-ml-sm"
            >
              {{ project.tasks?.length || 0 }} Tasks
            </q-chip>
          </q-card-section>

          <q-card-actions>
            <q-btn flat color="primary" label="View" @click.stop="navigateToProject(project)" />
            <q-btn flat color="negative" label="Delete" @click.stop="deleteProject(project.id)" />
          </q-card-actions>
        </q-card>
      </div>
    </div>
  </q-page>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { api } from 'src/api/client'

const router = useRouter()

const projects = ref([])
const showProjectForm = ref(false)
const newProject = ref({
  name: '',
  description: '',
  status: 'active'
})

onMounted(async () => {
  await fetchProjects()
})

const fetchProjects = async () => {
  try {
    const response = await api.get('/projects')
    projects.value = response.data.data || response.data
  } catch (error) {
    console.error('Failed to fetch projects:', error)
  }
}

const createProject = async () => {
  try {
    await api.post('/projects', {
      ...newProject.value,
      owner_id: 1 // Replace with actual user ID
    })
    showProjectForm.value = false
    newProject.value = { name: '', description: '', status: 'active' }
    await fetchProjects()
  } catch (error) {
    console.error('Failed to create project:', error)
  }
}

const navigateToProject = (project) => {
  router.push({ name: 'project-detail', params: { id: project.id } })
}

const deleteProject = async (projectId) => {
  if (confirm('Are you sure you want to delete this project?')) {
    try {
      await api.delete(`/projects/${projectId}`)
      await fetchProjects()
    } catch (error) {
      console.error('Failed to delete project:', error)
    }
  }
}

const getStatusColor = (status) => {
  const colors = {
    active: 'positive',
    completed: 'info',
    archived: 'grey'
  }
  return colors[status] || 'grey'
}
</script>
