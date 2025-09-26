pipeline {
  agent any
  options {
      gitLabConnection('cardiff_git')
  }
  stages {
    stage('Build Frontend') {
      steps {
        script {
          gitlabCommitStatus('Build Frontend') {
            dir('dashboard/frontend') {
              sh 'chmod +x build_react.sh'
              sh './build_react.sh'
            }
          }
        }
      }
    }
    stage('Build Backend') {
      steps {
        script {
          gitlabCommitStatus('Build Backend') {
            dir('odissys_connect') {
              sh 'chmod +x build_django.sh'
              sh './build_django.sh'
            }
          }
        }
      }
    }
    stage('Build PHP') {
      steps {
        script {
          gitlabCommitStatus('Build PHP') {
            dir('php') {
              sh 'chmod +x build_php.sh'
              sh './build_php.sh'
            }
          }
        }
      }
    }
  }
  post {
    always {
      cleanWs()
    }
  }
}
