<%@ page contentType="text/html;charset=UTF-8" pageEncoding="UTF-8" %>
<%@ taglib prefix="c" uri="jakarta.tags.core" %>
<%@ taglib prefix="fmt" uri="jakarta.tags.fmt" %>
<%@ taglib prefix="t" tagdir="/WEB-INF/tags" %>
<%@ include file="/WEB-INF/jspf/datos-ejemplo.jspf" %>
<%-- Sin ?id: libro nuevo. Con ?id: editar --%>
<c:forEach var="x" items="${libros}">
    <c:if test="${x.id.toString() == param.id}"><c:set var="l" value="${x}"/></c:if>
</c:forEach>
<t:pagina titulo="${empty l ? 'Vender un libro' : 'Editar libro'}">
    <h1>${empty l ? 'Vender un libro' : 'Editar libro'}</h1>
    <div class="tres">
        <form class="tarjeta" id="form-vender" action="mis-libros.jsp" method="post">
            <div class="campo"><label for="titulo">Título</label><input type="text" id="titulo" name="titulo" value="<c:out value='${l.titulo}'/>" required></div>
            <div class="par">
                <div class="campo"><label for="isbn">ISBN</label><input type="text" id="isbn" name="isbn" value="<c:out value='${l.isbn}'/>"></div>
                <div class="campo"><label for="precio">Precio (€)</label><input type="text" id="precio" name="precio" inputmode="decimal" pattern="[0-9]+([.,][0-9]{1,2})?" value="<c:if test='${not empty l}'><fmt:formatNumber value='${l.precio}' pattern='0.00'/></c:if>" required></div>
            </div>
            <div class="par">
                <div class="campo"><label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria">
                        <c:forEach var="cat" items="${categorias}"><option ${cat == l.categoria ? 'selected' : ''}>${cat}</option></c:forEach>
                    </select>
                </div>
                <div class="campo"><label for="editorial">Editorial</label><input type="text" id="editorial" name="editorial" value="<c:out value='${l.editorial}'/>"></div>
            </div>
            <div class="par">
                <div class="campo"><label for="autor">Autor</label><input type="text" id="autor" name="autor" value="<c:out value='${l.autor}'/>" required></div>
                <div class="campo"><label for="estado">Estado del libro</label>
                    <select id="estado" name="estado">
                        <c:forEach var="e" items="${estados}"><option ${e == l.estado ? 'selected' : ''}>${e}</option></c:forEach>
                    </select>
                </div>
            </div>
            <div class="campo"><label for="descripcion">Descripción</label><textarea id="descripcion" name="descripcion" rows="4"><c:out value="${l.descripcion}"/></textarea></div>
            <div class="campo"><label for="imagenUrl">Portada (URL de imagen)</label><input type="text" id="imagenUrl" name="imagenUrl"></div>
            <div class="botones">
                <button class="btn btn-rastro" type="submit">${empty l ? 'Publicar en El Rastro' : 'Guardar cambios'}</button>
                <a class="btn btn-secundario" href="mis-libros.jsp">Cancelar</a>
            </div>
        </form>
        <aside>
            <div class="tarjeta" aria-live="polite">
                <h2>Vista previa</h2>
                <div class="portada previa" id="v-portada" style="background:${empty l ? '#7c2d12' : l.color}" data-vista="titulo"></div>
                <p>
                    <span class="estado" data-vista="estado"></span><br>
                    <strong data-vista="titulo"></strong><br>
                    <span class="sl" data-vista="autor"></span><br>
                    <strong data-vista="precio"></strong>
                </p>
            </div>
        </aside>
    </div>
    <script src="js/vista-previa.js"></script>
</t:pagina>
