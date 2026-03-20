<script>
window.google = {
    script: {
        run: {
            withSuccessHandler: function(cb) {
                // Return a fresh proxy object to avoid overwriting callbacks if multiple requests happen
                const runner = Object.create(this);
                runner.onSuccess = cb;
                return runner;
            },
            withFailureHandler: function(cb) {
                this.onFailure = cb;
                return this;
            },
            _execute: async function(url, method = 'GET', body = null) {
                const successCb = this.onSuccess;
                const failureCb = this.onFailure;
                
                try {
                    const options = { method, headers: {} };
                    if (body) {
                        options.headers['Content-Type'] = 'application/json';
                        options.body = JSON.stringify(body);
                    }
                    const res = await fetch(url, options);
                    const data = await res.json();
                    if (successCb) successCb(data);
                } catch (e) {
                    if (failureCb) failureCb(e);
                }
            },
            verifyLogin: function(username, password) { this._execute('/api/login', 'POST', { username, password }); },
            initializeDatabase: function() { if (this.onSuccess) this.onSuccess("Database is managed locally via setup_db.js"); },
            getDashboardStats: function() { this._execute('/api/dashboard'); },
            getSekolah: function() { this._execute('/api/sekolah'); },
            saveSekolah: function(data, user) { this._execute('/api/sekolah', 'POST', data); },
            deleteSekolah: function(id, user) { this._execute('/api/sekolah/' + id, 'DELETE'); },
            getMenu: function() { this._execute('/api/menu'); },
            saveMenu: function(data, user) { this._execute('/api/menu', 'POST', data); },
            deleteMenu: function(id, user) { this._execute('/api/menu/' + id, 'DELETE'); },
            getBahan: function() { this._execute('/api/bahan'); },
            saveBahan: function(data, user) { this._execute('/api/bahan', 'POST', data); },
            deleteBahan: function(id, user) { this._execute('/api/bahan/' + id, 'DELETE'); },
            getDistribusi: function() { this._execute('/api/distribusi'); },
            saveDistribusi: function(data, user) { this._execute('/api/distribusi', 'POST', data); },
            deleteDistribusi: function(id, user) { this._execute('/api/distribusi/' + id, 'DELETE'); },
            getKaryawan: function() { this._execute('/api/karyawan'); },
            saveKaryawan: function(data, user) { this._execute('/api/karyawan', 'POST', data); },
            deleteKaryawan: function(id, user) { this._execute('/api/karyawan/' + id, 'DELETE'); },
            getUsers: function() { this._execute('/api/users'); },
            saveUser: function(data, user) { this._execute('/api/users', 'POST', data); },
            deleteUser: function(id, user) { this._execute('/api/users/' + id, 'DELETE'); }
        }
    }
};
</script>
