<%@ page contentType="text/html;charset=UTF-8" pageEncoding="UTF-8" %>
<%@ taglib prefix="c" uri="jakarta.tags.core" %>
<%@ taglib prefix="fmt" uri="jakarta.tags.fmt" %>
<%@ taglib prefix="t" tagdir="/WEB-INF/tags" %>
<%@ include file="/WEB-INF/jspf/datos-ejemplo.jspf" %>
<t:pagina titulo="Catálogo">
    <h1>El Rastro</h1>
    <%-- Búsqueda y filtros: se envían por GET; los aplicará CatalogoServlet --%>
    <form action="catalogo.jsp" method="get">
        <div class="barra-superior">
            <label class="solo-lectores" for="q">Buscar libros</label>
            <input type="search" id="q" name="q" value="<c:out value='${param.q}'/>" placeholder="Título, autor, editorial o categoría">
            <button class="btn btn-rastro" type="submit">Buscar</button>
        </div>
        <div class="cuerpo-cat">
            <aside class="filtros" aria-label="Filtros">
                <div class="tarjeta">
                    <h2>Filtros</h2>
                    <fieldset><legend>Categoría</legend>
                        <c:forEach var="cat" items="${categorias}">
                            <label class="opcion"><input type="checkbox" name="categoria" value="${cat}"> ${cat}</label>
                        </c:forEach>
                    </fieldset>
                    <fieldset><legend>Estado</legend>
                        <label class="opcion"><input type="radio" name="estado" value="" checked> Cualquiera</label>
                        <c:forEach var="e" items="${estados}">
                            <label class="opcion"><input type="radio" name="estado" value="${e}"> ${e}</label>
                        </c:forEach>
                    </fieldset>
                    <button class="btn btn-secundario btn-bloque" type="submit">Aplicar</button>
                </div>
            </aside>
            <section aria-label="Resultados">
                <p class="pequeno">${libros.size()} libros encontrados</p>
                <div class="libros">
                    <c:forEach var="l" items="${libros}">
                        <article class="libro">
                            <a class="portada" style="background:${l.color}" href="libro.jsp?id=${l.id}">
                                <c:if test="${l.vendido}"><span class="vendido">Vendido</span></c:if>
                                <c:out value="${l.titulo}"/>
                            </a>
                            <div class="datos">
                                <span class="estado">${l.estado}</span>
                                <a class="titulo" href="libro.jsp?id=${l.id}"><c:out value="${l.titulo}"/></a>
                                <span class="autor"><c:out value="${l.autor}"/></span>
                                <span class="precio"><fmt:formatNumber value="${l.precio}" pattern="#,##0.00 €"/></span>
                                <c:choose>
                                    <c:when test="${l.vendido}"><span class="btn btn-secundario btn-pequeno agotado">Agotado</span></c:when>
                                    <c:when test="${l.enCarrito}"><a class="btn btn-secundario btn-pequeno" href="carrito.jsp">Ya está en tu carrito</a></c:when>
                                    <c:otherwise><a class="btn btn-rastro btn-pequeno" href="carrito.jsp">Añadir al carrito</a></c:otherwise>
                                </c:choose>
                            </div>
                        </article>
                    </c:forEach>
                </div>
            </section>
        </div>
    </form>
</t:pagina>
