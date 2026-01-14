<template>
  <q-page class="q-pa-md">
    <div class="row items-center q-mb-lg">
      <q-btn flat round dense icon="arrow_back" @click="goBack" />
      <h4 v-if="task" class="q-ma-none q-ml-md">{{ task.title }}</h4>
    </div>

    <!-- Task Details -->
    <div v-if="task" class="row q-col-gutter-md">
      <div class="col-xs-12 col-md-8">
        <q-card class="q-mb-md">
          <q-card-section>
            <div class="text-h6 q-mb-md">{{ task.title }}</div>
            <div class="q-mb-md">
              <div class="text-subtitle2">Description</div>
              <p>{{ task.description || 'No description' }}</p>
            </div>

            <div class="row q-col-gutter-md q-mb-md">
              <div class="col-6">
                <div class="text-subtitle2">Status</div>
                <q-select 
                  v-model="task.status" 
                  :options="['todo', 'in_progress', 'review', 'done']"
                  outlined
                  dense
                  @update:model-value="updateTask"
                />
              </div>
              <div class="col-6">
                <div class="text-subtitle2">Priority</div>
                <q-select 
                  v-model="task.priority" 
                  :options="['low', 'medium', 'high', 'critical']"
                  outlined
                  dense
                  @update:model-value="updateTask"
                />
              </div>
            </div>

            <div class="row q-col-gutter-md q-mb-md">
              <div class="col-6">
                <div class="text-subtitle2">Due Date</div>
                <q-input 
                  v-model="task.due_date" 
                  outlined 
                  dense 
                  type="date"
                  @update:model-value="updateTask"
                />
              </div>
              <div class="col-6">
                <div class="text-subtitle2">Story Points</div>
                <q-input 
                  v-model.number="task.story_points" 
                  outlined 
                  dense 
                  type="number"
                  @update:model-value="updateTask"
                />
              </div>
            </div>
          </q-card-section>
        </q-card>

        <!-- Comments Section -->
        <q-card>
          <q-card-section>
            <div class="text-h6 q-mb-md">Comments</div>

            <!-- Add Comment -->
            <div class="q-mb-md">
              <q-input 
                v-model="newComment" 
                label="Add a comment..." 
                outlined 
                dense 
                type="textarea"
                rows="3"
              />
              <q-btn 
                color="primary" 
                label="Post" 
                @click="addComment"
                class="q-mt-sm"
              />
            </div>

            <!-- Comments List -->
            <div v-if="comments.length === 0" class="text-center text-grey q-my-md">
              <p>No comments yet</p>
            </div>

            <div 
              v-for="comment in comments" 
              :key="comment.id"
              class="q-mb-md"
              style="border-bottom: 1px solid #e0e0e0; padding-bottom: 12px;"
            >
              <div class="row items-center q-mb-sm">
                <q-avatar 
                  :name="comment.user?.name" 
                  color="primary" 
                  text-color="white"
                  size="32px"
                />
                <div class="q-ml-md">
                  <div class="text-weight-bold">{{ comment.user?.name || 'Unknown' }}</div>
                  <div class="text-caption text-grey">{{ formatDate(comment.created_at) }}</div>
                </div>
              </div>
              <p class="q-ma-none q-ml-lg">{{ comment.content }}</p>
            </div>
          </q-card-section>
        </q-card>
      </div>

      <!-- Sidebar -->
      <div class="col-xs-12 col-md-4">
        <q-card class="q-mb-md">
          <q-card-section>
            <div class="text-subtitle2 q-mb-md">Assignee</div>
            <q-select 
              v-model="selectedAssignee"
              :options="users"
              option-value="id"
              option-label="name"
              outlined
              dense
              emit-value
              map-options
              clearable
              @update:model-value="updateAssignee"
            />
          </q-card-section>
        </q-card>

        <q-card>
          <q-card-section>
            <div class="text-subtitle2 q-mb-md">Task Info</div>
            <div class="q-mb-md">
              <div class="text-caption text-grey">Status</div>
              <q-chip 
                :color="getStatusColor(task.status)" 
                text-color="white"
              >
                {{ task.status }}
              </q-chip>
            </div>
            <div class="q-mb-md">
              <div class="text-caption text-grey">Priority</div>
              <q-chip 
                :color="getPriorityColor(task.priority)" 
                text-color="white"
              >
                {{ task.priority }}
              </q-chip>
            </div>
            <div class="q-mb-md">
              <div class="text-caption text-grey">Created</div>
              <p class="q-ma-none">{{ formatDate(task.created_at) }}</p>
            </div>
            <div class="q-mb-md">
              <div class="text-caption text-grey">Updated</div>
              <p class="q-ma-none">{{ formatDate(task.updated_at) }}</p>
            </div>
          </q-card-section>
        </q-card>

        <q-card class="q-mt-md">
          <q-card-actions>
            <q-btn 
              flat 
              color="negative" 
              label="Delete Task"
              @click="deleteTask"
              class="full-width"
            />
          </q-card-actions>
        </q-card>
      </div>
    </div>
  </q-page>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { api } from 'src/api/client'

const router = useRouter()
const route = useRoute()

const task = ref(null)
const comments = ref([])
const newComment = ref('')
const selectedAssignee = ref(null)
const users = ref([
  { id: 1, name: 'John Doe' },
  { id: 2, name: 'Jane Smith' },
  { id: 3, name: 'Bob Johnson' }
])

onMounted(async () => {
  await fetchTask()
  await fetchComments()
})

const fetchTask = async () => {
  try {
    const response = await api.get(
      `/projects/${route.params.projectId}/tasks/${route.params.taskId}`
    )
    task.value = response.data
    selectedAssignee.value = task.value.assignee_id
  } catch (error) {
    console.error('Failed to fetch task:', error)
  }
}

const fetchComments = async () => {
  try {
    const response = await api.get(
      `/projects/${route.params.projectId}/tasks/${route.params.taskId}/comments`
    )
    comments.value = response.data.data || response.data
  } catch (error) {
    console.error('Failed to fetch comments:', error)
  }
}

const updateTask = async () => {
  try {
    await api.patch(
      `/projects/${route.params.projectId}/tasks/${route.params.taskId}`,
      {
        status: task.value.status,
        priority: task.value.priority,
        due_date: task.value.due_date,
        story_points: task.value.story_points
      }
    )
  } catch (error) {
    console.error('Failed to update task:', error)
  }
}

const updateAssignee = async () => {
  try {
    await api.patch(
      `/projects/${route.params.projectId}/tasks/${route.params.taskId}`,
      { assignee_id: selectedAssignee.value }
    )
    await fetchTask()
  } catch (error) {
    console.error('Failed to update assignee:', error)
  }
}

const addComment = async () => {
  if (!newComment.value.trim()) return

  try {
    await api.post(
      `/projects/${route.params.projectId}/tasks/${route.params.taskId}/comments`,
      {
        content: newComment.value,
        user_id: 1 // Replace with actual user ID
      }
    )
    newComment.value = ''
    await fetchComments()
  } catch (error) {
    console.error('Failed to add comment:', error)
  }
}

const deleteTask = async () => {
  if (confirm('Are you sure you want to delete this task?')) {
    try {
      await api.delete(
        `/projects/${route.params.projectId}/tasks/${route.params.taskId}`
      )
      router.back()
    } catch (error) {
      console.error('Failed to delete task:', error)
    }
  }
}

const goBack = () => {
  router.back()
}

const getStatusColor = (status) => {
  const colors = {
    todo: 'info',
    in_progress: 'warning',
    review: 'orange',
    done: 'positive'
  }
  return colors[status] || 'grey'
}

const getPriorityColor = (priority) => {
  const colors = {
    low: 'info',
    medium: 'warning',
    high: 'orange',
    critical: 'negative'
  }
  return colors[priority] || 'grey'
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}
</script>
